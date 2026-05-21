<?php

namespace Engine\Services;

use Modules\Core\Services\MatchdayService;
use Modules\Core\Services\StandingService;
use Modules\Lineups\Models\LineupModel;
use Modules\Lineups\Models\LineupPlayerModel;
use Modules\Matchdays\Models\FixtureModel;
use Modules\Matchdays\Models\MatchdayModel;
use Modules\Matchdays\Models\PlayerVoteModel;

class MatchEngineService
{
    protected $fixtureModel;
    protected $matchdayModel;
    protected $lineupModel;
    protected $lineupPlayerModel;
    protected $playerVoteModel;
    protected $playerScoreService;
    protected $teamScoreService;
    protected $defenseModifier;
    protected $fixtureEventService;

    public function __construct()
    {
        $this->fixtureModel      = new FixtureModel();
        $this->matchdayModel     = new MatchdayModel();
        $this->lineupModel       = new LineupModel();
        $this->lineupPlayerModel = new LineupPlayerModel();
        $this->playerVoteModel   = new PlayerVoteModel();
        $this->playerScoreService = new PlayerScoreService();
        $this->teamScoreService   = new TeamScoreService();
        $this->defenseModifier    = new DefenseModifierService();
        $this->fixtureEventService = new FixtureEventService();
    }

    /**
     * Processa una partita: calcola punteggi, converte in gol, salva risultato, aggiorna classifica.
     *
     * @param int $fixtureId
     * @param bool $updateStandings
     * @return array ['home'=>array, 'away'=>array, 'fixture_id'=>int]
     */
    public function processMatch(int $fixtureId, bool $updateStandings = true): array
    {
        $fixture = $this->fixtureModel->find($fixtureId);
        if (!$fixture) {
            throw new \RuntimeException('Partita non trovata');
        }

        $matchdayId = $fixture['matchday_id'];
        $matchday   = $this->matchdayModel->find($matchdayId);
        $leagueId   = $matchday['league_id'] ?? 0;

        // 1. Calcola punteggio casa
        $homeResult = $this->calculateTeamScore(
            $matchdayId,
            $fixture['home_team_id'],
            $leagueId
        );

        // 2. Calcola punteggio trasferta
        $awayResult = $this->calculateTeamScore(
            $matchdayId,
            $fixture['away_team_id'],
            $leagueId
        );

        // 3. Salva risultato partita
        $this->fixtureModel->update($fixtureId, [
            'home_score'  => $homeResult['goals'],
            'away_score'  => $awayResult['goals'],
            'home_points' => $homeResult['total_points'] ?? $homeResult['points'] ?? 0,
            'away_points' => $awayResult['total_points'] ?? $awayResult['points'] ?? 0,
            'status'      => 'completed',
            'processed'   => 1,
        ]);

        // Triggera evento partita completata (live standings)
        \CodeIgniter\Events\Events::trigger('fixture_completed', [
            'fixture_id'    => $fixtureId,
            'matchday_id'   => $matchdayId,
            'league_id'     => $leagueId,
            'home_team_id'  => $fixture['home_team_id'],
            'away_team_id'  => $fixture['away_team_id'],
            'home_score'    => $homeResult['goals'],
            'away_score'    => $awayResult['goals'],
            'home_points'   => $homeResult['total_points'] ?? $homeResult['points'],
            'away_points'   => $awayResult['total_points'] ?? $awayResult['points'],
        ]);

        // 4. Genera cronologia eventi dai voti
        $this->fixtureEventService->clear($fixtureId);
        $allVotes = $this->playerVoteModel
            ->where('matchday_id', $matchdayId)
            ->whereIn('player_id', $this->getLineupPlayerIds($matchdayId, $fixture['home_team_id'], $fixture['away_team_id']))
            ->findAll();
        $this->fixtureEventService->generateFromVotes($fixtureId, $allVotes);

        // 5. Aggiorna classifica
        if ($updateStandings && $leagueId > 0) {
            StandingService::calculate($leagueId);
        }

        return [
            'home'       => $homeResult,
            'away'       => $awayResult,
            'fixture_id' => $fixtureId,
        ];
    }

    /**
     * Recupera gli ID dei giocatori nelle formazioni di entrambe le squadre.
     */
    protected function getLineupPlayerIds(int $matchdayId, int $homeTeamId, int $awayTeamId): array
    {
        $lineups = $this->lineupModel
            ->where('matchday_id', $matchdayId)
            ->whereIn('fantasy_team_id', [$homeTeamId, $awayTeamId])
            ->findAll();

        $lineupIds = array_column($lineups, 'id');

        if (empty($lineupIds)) {
            return [];
        }

        $players = $this->lineupPlayerModel
            ->whereIn('lineup_id', $lineupIds)
            ->where('starter', 1)
            ->findAll();

        return array_column($players, 'player_id');
    }

    /**
     * Avvia il processamento asincrono di tutte le partite di una giornata.
     *
     * @param int $matchdayId
     * @return array
     */
    public function processMatchday(int $matchdayId): array
    {
        $matchday = $this->matchdayModel->find($matchdayId);
        if (!$matchday) {
            throw new \RuntimeException('Giornata non trovata');
        }

        MatchdayService::complete($matchdayId);

        return [];
    }

    /**
     * Calcola il punteggio completo di una squadra per una giornata.
     */
    protected function calculateTeamScore(int $matchdayId, int $fantasyTeamId, int $leagueId): array
    {
        // Carica formazione
        $lineup = $this->lineupModel
            ->where('matchday_id', $matchdayId)
            ->where('fantasy_team_id', $fantasyTeamId)
            ->first();

        if (!$lineup) {
            return [
                'points'        => 0,
                'defense_bonus' => 0,
                'total_points'  => 0,
                'goals'         => 0,
                'players'       => [],
            ];
        }

        // Carica giocatori titolari
        $players = $this->lineupPlayerModel
            ->where('lineup_id', $lineup['id'])
            ->where('starter', 1)
            ->findAll();

        $playerScores = [];
        $defenderVotes = [];

        foreach ($players as $player) {
            // Carica voto del giocatore per questa giornata
            $vote = $this->playerVoteModel
                ->where('matchday_id', $matchdayId)
                ->where('player_id', $player['player_id'])
                ->first();

            if (!$vote) {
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

            $score = $this->playerScoreService->calculateWithCaptain(
                (float) ($vote['vote'] ?? 0),
                $stats,
                $leagueId,
                (bool) ($player['is_captain'] ?? 0)
            );

            $playerScores[] = $score;

            // Se è difensore, aggiungi voto per modificatore difesa
            if ($this->isDefender($player['position'])) {
                $defenderVotes[] = (float) ($vote['vote'] ?? 0);
            }
        }

        // Calcola punteggio squadra con modificatore difesa
        $result = $this->teamScoreService->calculateWithDefense($playerScores, $defenderVotes);
        $result['players'] = $playerScores;

        return $result;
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
}
