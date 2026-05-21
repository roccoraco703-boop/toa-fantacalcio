<?php

namespace Engine\Services;

use Modules\Lineups\Models\LineupModel;
use Modules\Lineups\Models\LineupPlayerModel;
use Modules\Matchdays\Models\PlayerVoteModel;

class BenchManagerService
{
    protected $lineupModel;
    protected $lineupPlayerModel;
    protected $playerVoteModel;
    protected $playerScoreService;

    public function __construct()
    {
        $this->lineupModel       = new LineupModel();
        $this->lineupPlayerModel = new LineupPlayerModel();
        $this->playerVoteModel   = new PlayerVoteModel();
        $this->playerScoreService = new PlayerScoreService();
    }

    /**
     * Applica sostituzioni automatiche alla formazione.
     *
     * @param int $matchdayId
     * @param int $fantasyTeamId
     * @param int $maxSubs    Numero massimo sostituzioni permesse
     * @param int $leagueId   Per regole dinamiche punteggio
     * @return array Formazione aggiornata con sostituzioni e score ricalcolato
     */
    public function applySubstitutions(int $matchdayId, int $fantasyTeamId, int $maxSubs = 3, int $leagueId = 0): array
    {
        // 1. Carica formazione
        $lineup = $this->lineupModel
            ->where('matchday_id', $matchdayId)
            ->where('fantasy_team_id', $fantasyTeamId)
            ->first();

        if (!$lineup) {
            return [
                'players'       => [],
                'substitutions' => [],
                'score'         => 0,
            ];
        }

        $players = $this->lineupPlayerModel
            ->where('lineup_id', $lineup['id'])
            ->findAll();

        // 2. Separa titolari e riserve
        $starters = array_filter($players, fn($p) => $p['starter'] == 1);
        $bench    = array_filter($players, fn($p) => $p['starter'] == 0);

        // 3. Ordina riserve per priorità (presumiamo ordine d'inserimento)
        usort($bench, fn($a, $b) => $a['id'] <=> $b['id']);

        $substitutions = [];
        $usedBench     = [];

        // 4. Per ogni titolare verifica SV
        foreach ($starters as &$starter) {
            $vote = $this->playerVoteModel
                ->where('matchday_id', $matchdayId)
                ->where('player_id', $starter['player_id'])
                ->first();

            // Se ha voto valido, salta
            if ($vote && ($vote['vote'] ?? 0) > 0) {
                continue;
            }

            // Cerca riserva compatibile
            foreach ($bench as $key => $reserve) {
                if (in_array($reserve['player_id'], $usedBench)) {
                    continue;
                }

                if ($this->rolesCompatible($starter['position'], $reserve['position'])) {
                    $substitutions[] = [
                        'out' => $starter['player_id'],
                        'in'  => $reserve['player_id'],
                        'position' => $starter['position'],
                    ];
                    $usedBench[] = $reserve['player_id'];
                    $starter['replaced_by'] = $reserve['player_id'];
                    break;
                }
            }

            // Raggiunto max sostituzioni
            if (count($substitutions) >= $maxSubs) {
                break;
            }
        }

        // 5. Ricostruisci lista giocatori effettivi in campo
        $effectivePlayers = [];
        $captainReplaced  = false;
        $viceCaptainId    = null;

        foreach ($starters as $starter) {
            if (!empty($starter['replaced_by'])) {
                // Usa la riserva al posto del titolare SV
                foreach ($bench as $reserve) {
                    if ($reserve['player_id'] == $starter['replaced_by']) {
                        // Se capitano sostituito, la riserva eredita la fascia
                        if ($starter['is_captain'] ?? 0) {
                            $reserve['is_captain'] = 1;
                            $captainReplaced = true;
                        }
                        $effectivePlayers[] = $reserve;
                        break;
                    }
                }
            } else {
                $effectivePlayers[] = $starter;
            }

            // Trova vice-capitano originale (se non è stato sostituito)
            if (($starter['is_vice_captain'] ?? 0) && empty($starter['replaced_by'])) {
                $viceCaptainId = $starter['player_id'];
            }
        }

        // 6. Se capitano è stato sostituito e vice-capitano è ancora in campo,
        //    il vice eredita il bonus capitano
        if ($captainReplaced && $viceCaptainId) {
            foreach ($effectivePlayers as &$player) {
                if ($player['player_id'] == $viceCaptainId) {
                    $player['is_captain'] = 1;
                    $player['is_vice_captain'] = 0;
                    break;
                }
            }
        }

        // 7. Ricalcola score
        $score = $this->recalculateScore($effectivePlayers, $matchdayId, $leagueId);

        return [
            'players'       => $effectivePlayers,
            'substitutions' => $substitutions,
            'score'         => $score,
        ];
    }

    /**
     * Verifica compatibilità ruoli per sostituzione.
     */
    protected function rolesCompatible(?string $starterRole, ?string $reserveRole): bool
    {
        if (!$starterRole || !$reserveRole) {
            return false;
        }

        $starterRole = strtoupper($starterRole);
        $reserveRole = strtoupper($reserveRole);

        // Ruoli base
        $map = [
            'P'  => ['P', 'GK', 'PORT'],
            'D'  => ['D', 'DC', 'DD', 'DS', 'DG', 'DR', 'DIF', 'DEF'],
            'C'  => ['C', 'CC', 'CD', 'CS', 'CM', 'CAM', 'CDM', 'MED', 'MID'],
            'A'  => ['A', 'AC', 'AD', 'AS', 'AT', 'ATT', 'ST', 'FW'],
        ];

        // Trova il gruppo del titolare
        $starterGroup = null;
        foreach ($map as $group => $roles) {
            if (in_array($starterRole, $roles)) {
                $starterGroup = $group;
                break;
            }
        }

        if (!$starterGroup) {
            return false;
        }

        // Verifica se riserva appartiene allo stesso gruppo
        return in_array($reserveRole, $map[$starterGroup]);
    }

    /**
     * Ricalcola il punteggio totale con i giocatori effettivi in campo.
     */
    protected function recalculateScore(array $effectivePlayers, int $matchdayId, int $leagueId): float
    {
        $total = 0;

        foreach ($effectivePlayers as $player) {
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

            $total += $this->playerScoreService->calculateWithCaptain(
                (float) $vote['vote'],
                $stats,
                $leagueId,
                (bool) ($player['is_captain'] ?? 0)
            );
        }

        return round($total, 2);
    }
}
