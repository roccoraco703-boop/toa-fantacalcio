<?php

namespace Modules\Realtime\Services;

use Modules\Realtime\Models\RealtimeScoreModel;
use Engine\Services\MatchEngineService;

class LiveScoreService
{
    protected $scoreModel;
    protected $broadcast;

    public function __construct()
    {
        $this->scoreModel = new RealtimeScoreModel();
        $this->broadcast  = new RealtimeBroadcastService();
    }

    /**
     * Calcola e salva lo score live di una partita.
     */
    public function calculate(int $fixtureId): array
    {
        // Recupera punteggio aggiornato tramite engine
        $engine = new MatchEngineService();
        $result = $engine->processMatch($fixtureId);

        $homePoints = (float) ($result['home']['total_points'] ?? $result['home']['points'] ?? 0);
        $awayPoints = (float) ($result['away']['total_points'] ?? $result['away']['points'] ?? 0);

        $homeGoals = $this->pointsToGoals($homePoints);
        $awayGoals = $this->pointsToGoals($awayPoints);

        $this->scoreModel->update($fixtureId, [
            'home_live_points' => $homePoints,
            'away_live_points' => $awayPoints,
            'home_live_goals'  => $homeGoals,
            'away_live_goals'  => $awayGoals,
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);

        $this->broadcast->matchUpdated($fixtureId, [
            'fixture_id'       => $fixtureId,
            'home_live_points' => $homePoints,
            'away_live_points' => $awayPoints,
            'home_live_goals'  => $homeGoals,
            'away_live_goals'  => $awayGoals,
        ]);

        return [
            'fixture_id'       => $fixtureId,
            'home_live_points' => $homePoints,
            'away_live_points' => $awayPoints,
            'home_live_goals'  => $homeGoals,
            'away_live_goals'  => $awayGoals,
        ];
    }

    /**
     * Converte punteggio in gol.
     */
    protected function pointsToGoals(float $points): int
    {
        if ($points < 66) {
            return 0;
        }
        return (int) floor(($points - 66) / 6) + 1;
    }
}
