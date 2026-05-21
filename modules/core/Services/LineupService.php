<?php

namespace Modules\Core\Services;

use Modules\Lineups\Models\LineupModel;
use Modules\Lineups\Models\LineupPlayerModel;

class LineupService
{
    /**
     * Crea una formazione con validazione dei giocatori.
     */
    public static function create(int $matchdayId, int $fantasyTeamId, array $players): int|false
    {
        $lineupModel = new LineupModel();

        // Verifica se esiste già una formazione per questa giornata e squadra
        $existing = $lineupModel
            ->where('matchday_id', $matchdayId)
            ->where('fantasy_team_id', $fantasyTeamId)
            ->first();

        if ($existing) {
            // Elimina i giocatori precedenti
            $lineupPlayerModel = new LineupPlayerModel();
            $lineupPlayerModel->where('lineup_id', $existing['id'])->delete();
            $lineupModel->delete($existing['id']);
        }

        // Crea la formazione
        $lineupId = $lineupModel->insert([
            'matchday_id'      => $matchdayId,
            'fantasy_team_id'  => $fantasyTeamId,
            'status'           => 'confirmed',
        ]);

        if (!$lineupId) {
            return false;
        }

        // Aggiungi i giocatori
        $lineupPlayerModel = new LineupPlayerModel();

        foreach ($players as $player) {
            $lineupPlayerModel->insert([
                'lineup_id'  => $lineupId,
                'player_id'  => $player['player_id'],
                'position'   => $player['position'] ?? null,
                'starter'    => $player['starter'] ?? 1,
            ]);
        }

        return $lineupId;
    }

    /**
     * Calcola il punteggio totale di una formazione per una giornata.
     */
    public static function calculateScore(int $lineupId): float
    {
        $lineupPlayerModel = new LineupPlayerModel();

        $players = $lineupPlayerModel
            ->where('lineup_id', $lineupId)
            ->where('starter', 1)
            ->findAll();

        $totalScore = 0.0;

        foreach ($players as $player) {
            $vote = VoteService::getVote($player['player_id']);
            if ($vote !== null) {
                $totalScore += (float) $vote['final_score'];
            }
        }

        return $totalScore;
    }
}
