<?php

namespace Engine\Services;

use Modules\Lineups\Models\LineupModel;
use Modules\Lineups\Models\LineupPlayerModel;
use Modules\Matchdays\Models\PlayerVoteModel;

class MatchCalculationService
{
    protected $lineupModel;
    protected $lineupPlayerModel;
    protected $playerVoteModel;
    protected $playerScoreService;
    protected $defenseModifier;
    protected $benchManager;
    protected $teamScoreService;

    public function __construct()
    {
        $this->lineupModel       = new LineupModel();
        $this->lineupPlayerModel = new LineupPlayerModel();
        $this->playerVoteModel   = new PlayerVoteModel();
        $this->playerScoreService = new PlayerScoreService();
        $this->defenseModifier    = new DefenseModifierService();
        $this->benchManager       = new BenchManagerService();
        $this->teamScoreService   = new TeamScoreService();
    }

    /**
     * Calcola il punteggio completo di una squadra per una giornata.
     *
     * Formula:
     * Final Team Score = Σ PlayerScores + DefenseModifier + CaptainBonus + BenchAdjustments
     *
     * @param int $matchdayId
     * @param int $fantasyTeamId
     * @param int $leagueId
     * @param int $maxSubs  Massimo sostituzioni permesse
     * @return array Report completo del calcolo
     */
    public function calculate(int $matchdayId, int $fantasyTeamId, int $leagueId, int $maxSubs = 3): array
    {
        // 1. Carica formazione
        $lineup = $this->lineupModel
            ->where('matchday_id', $matchdayId)
            ->where('fantasy_team_id', $fantasyTeamId)
            ->first();

        if (!$lineup) {
            return $this->emptyResult();
        }

        $players = $this->lineupPlayerModel
            ->where('lineup_id', $lineup['id'])
            ->findAll();

        // 2. Separa titolari e riserve
        $starters = array_values(array_filter($players, fn($p) => ($p['starter'] ?? 0) == 1));
        $bench    = array_values(array_filter($players, fn($p) => ($p['starter'] ?? 0) == 0));

        // 3. Calcola punteggi titolari e identifica SV
        $playerScores   = [];
        $defenderVotes  = [];
        $captainBonus   = 0;
        $missingVotes   = [];

        foreach ($starters as $player) {
            $vote = $this->playerVoteModel
                ->where('matchday_id', $matchdayId)
                ->where('player_id', $player['player_id'])
                ->first();

            if (!$vote || ($vote['vote'] ?? 0) <= 0) {
                $missingVotes[] = $player;
                $playerScores[] = [
                    'player_id'  => $player['player_id'],
                    'name'       => null,
                    'vote'       => 0,
                    'score'      => 0,
                    'is_captain' => $player['is_captain'] ?? 0,
                    'status'     => 'SV',
                ];
                continue;
            }

            $stats = [
                'goals'            => $vote['goals'] ?? 0,
                'assists'          => $vote['assists'] ?? 0,
                'yellow_cards'     => $vote['yellow_cards'] ?? 0,
                'red_cards'        => $vote['red_cards'] ?? 0,
                'penalties_scored' => 0,
                'penalties_missed' => 0,
                'own_goals'        => 0,
                'clean_sheet'      => $vote['clean_sheet'] ?? 0,
                'penalties_saved'  => 0,
            ];

            $isCaptain = (bool) ($player['is_captain'] ?? 0);
            $score = $this->playerScoreService->calculateWithCaptain(
                (float) $vote['vote'],
                $stats,
                $leagueId,
                $isCaptain
            );

            $playerScores[] = [
                'player_id'  => $player['player_id'],
                'name'       => null,
                'vote'       => (float) $vote['vote'],
                'score'      => $score,
                'is_captain' => $isCaptain ? 1 : 0,
                'status'     => 'played',
            ];

            // Bonus capitano effettivo (differenza tra con/senza bonus)
            if ($isCaptain) {
                $baseScore = $this->playerScoreService->calculate(
                    (float) $vote['vote'],
                    $stats,
                    $leagueId
                );
                $captainBonus = round($score - $baseScore, 2);
            }

            // Raccogli voti difensori per modificatore
            if ($this->isDefender($player['position'])) {
                $defenderVotes[] = (float) $vote['vote'];
            }
        }

        // 4. Applica sostituzioni automatiche (panchina)
        $substitutions = [];
        $benchScore    = 0;

        if (!empty($missingVotes) && !empty($bench)) {
            $subResult = $this->benchManager->applySubstitutions(
                $matchdayId,
                $fantasyTeamId,
                $maxSubs,
                $leagueId
            );

            $substitutions = $subResult['substitutions'];

            // Ricalcola con panchina applicata
            $playerScores = [];
            $defenderVotes = [];
            $captainBonus = 0;

            foreach ($subResult['players'] as $player) {
                $vote = $this->playerVoteModel
                    ->where('matchday_id', $matchdayId)
                    ->where('player_id', $player['player_id'])
                    ->first();

                if (!$vote || ($vote['vote'] ?? 0) <= 0) {
                    continue;
                }

                $stats = [
                    'goals'            => $vote['goals'] ?? 0,
                    'assists'          => $vote['assists'] ?? 0,
                    'yellow_cards'     => $vote['yellow_cards'] ?? 0,
                    'red_cards'        => $vote['red_cards'] ?? 0,
                    'penalties_scored' => 0,
                    'penalties_missed' => 0,
                    'own_goals'        => 0,
                    'clean_sheet'      => $vote['clean_sheet'] ?? 0,
                    'penalties_saved'  => 0,
                ];

                $isCaptain = (bool) ($player['is_captain'] ?? 0);
                $score = $this->playerScoreService->calculateWithCaptain(
                    (float) $vote['vote'],
                    $stats,
                    $leagueId,
                    $isCaptain
                );

                $playerScores[] = [
                    'player_id'  => $player['player_id'],
                    'name'       => null,
                    'vote'       => (float) $vote['vote'],
                    'score'      => $score,
                    'is_captain' => $isCaptain ? 1 : 0,
                    'status'     => in_array($player['player_id'], array_column($substitutions, 'in')) ? 'sub' : 'played',
                ];

                if ($isCaptain) {
                    $baseScore = $this->playerScoreService->calculate(
                        (float) $vote['vote'],
                        $stats,
                        $leagueId
                    );
                    $captainBonus = round($score - $baseScore, 2);
                }

                if ($this->isDefender($player['position'])) {
                    $defenderVotes[] = (float) $vote['vote'];
                }
            }

            $benchScore = $subResult['score'];
        }

        // 5. Calcola modificatore difesa
        $defenseResult = $this->defenseModifier->detail($defenderVotes);
        $defenseBonus  = $defenseResult['bonus'];

        // 6. Calcola punteggio totale e conversione gol
        $rawScores = array_column($playerScores, 'score');
        $teamResult = $this->teamScoreService->calculateWithDefense($rawScores, $defenderVotes);

        return [
            'fantasy_team_id' => $fantasyTeamId,
            'matchday_id'     => $matchdayId,
            'players'         => $playerScores,
            'summary'         => [
                'players_score'    => round(array_sum($rawScores), 2),
                'defense_bonus'    => $defenseBonus,
                'defense_average'=> $defenseResult['average'],
                'captain_bonus'    => $captainBonus,
                'bench_adjustment' => !empty($substitutions) ? round($benchScore - array_sum($rawScores), 2) : 0,
                'substitutions'    => count($substitutions),
                'total_points'     => $teamResult['total_points'],
                'goals'            => $teamResult['goals'],
            ],
            'substitutions'   => $substitutions,
            'defenders'         => $defenderVotes,
        ];
    }

    /**
     * Verifica se un giocatore è difensore.
     */
    protected function isDefender(?string $position): bool
    {
        if (!$position) {
            return false;
        }

        $defenderPositions = ['D', 'DC', 'DD', 'DS', 'DG', 'DR', 'DIF', 'DEF'];

        return in_array(strtoupper($position), $defenderPositions, true);
    }

    /**
     * Risultato vuoto quando non c'è formazione.
     */
    protected function emptyResult(): array
    {
        return [
            'fantasy_team_id' => 0,
            'matchday_id'     => 0,
            'players'         => [],
            'summary'         => [
                'players_score'    => 0,
                'defense_bonus'    => 0,
                'defense_average'  => 0,
                'captain_bonus'    => 0,
                'bench_adjustment' => 0,
                'substitutions'    => 0,
                'total_points'     => 0,
                'goals'            => 0,
            ],
            'substitutions'   => [],
            'defenders'       => [],
        ];
    }
}
