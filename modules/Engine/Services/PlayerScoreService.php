<?php

namespace Engine\Services;

use Engine\Models\FantasyRuleModel;

class PlayerScoreService
{
    /**
     * Calcola il punteggio fantasy di un giocatore.
     *
     * Formula: V + (G × bonus_goal) + (A × bonus_assist) − (YC × malus_giallo) − (RC × malus_rosso)
     */
    public function calculate(float $vote, array $stats, int $leagueId): float
    {
        $rules = (new FantasyRuleModel())->getByLeague($leagueId);

        $score = $vote;

        $score += ($stats['goals']        ?? 0) * $rules['goal_bonus'];
        $score += ($stats['assists']      ?? 0) * $rules['assist_bonus'];
        $score -= ($stats['yellow_cards'] ?? 0) * abs($rules['yellow_card_malus']);
        $score -= ($stats['red_cards']    ?? 0) * abs($rules['red_card_malus']);
        $score += ($stats['penalties_scored'] ?? 0) * $rules['penalty_scored_bonus'];
        $score -= ($stats['penalties_missed'] ?? 0) * abs($rules['penalty_missed_malus']);
        $score -= ($stats['own_goals']    ?? 0) * abs($rules['own_goal_malus']);
        $score += ($stats['clean_sheet']  ?? 0) * $rules['clean_sheet_bonus'];
        $score += ($stats['penalties_saved'] ?? 0) * $rules['save_penalty_bonus'];

        return round($score, 2);
    }

    /**
     * Calcola punteggio con bonus capitano applicato.
     */
    public function calculateWithCaptain(float $vote, array $stats, int $leagueId, bool $isCaptain = false): float
    {
        $score = $this->calculate($vote, $stats, $leagueId);

        if ($isCaptain) {
            $rules = (new FantasyRuleModel())->getByLeague($leagueId);
            $bonus = (float) ($rules['captain_bonus'] ?? 0.5);
            $score += $bonus;
        }

        return round($score, 2);
    }

    /**
     * Calcola i punteggi per tutti i giocatori della formazione.
     */
    public function calculateBatch(array $players): array
    {
        $scores = [];

        foreach ($players as $player) {
            $scores[$player['id']] = $this->calculate(
                $player['vote'],
                $player['stats'] ?? [],
                $player['league_id']
            );
        }

        return $scores;
    }
}