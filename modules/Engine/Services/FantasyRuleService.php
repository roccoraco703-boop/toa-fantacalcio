<?php

namespace Engine\Services;

use Engine\Models\FantasyRuleModel;

class FantasyRuleService
{
    protected $model;

    public function __construct()
    {
        $this->model = new FantasyRuleModel();
    }

    /**
     * Recupera le regole per una lega (crea default se mancanti).
     */
    public function getRules(int $leagueId): array
    {
        return $this->model->getByLeague($leagueId);
    }

    /**
     * Calcola il punteggio totale di un giocatore in base alle reghe.
     */
    public function calculatePlayerScore(array $rules, array $stats): float
    {
        $score = 0;

        $score += ($stats['goals']          ?? 0) * $rules['goal_bonus'];
        $score += ($stats['assists']        ?? 0) * $rules['assist_bonus'];
        $score += ($stats['yellow_cards']   ?? 0) * $rules['yellow_card_malus'];
        $score += ($stats['red_cards']      ?? 0) * $rules['red_card_malus'];
        $score += ($stats['penalties_scored'] ?? 0) * $rules['penalty_scored_bonus'];
        $score += ($stats['penalties_missed'] ?? 0) * $rules['penalty_missed_malus'];
        $score += ($stats['own_goals']      ?? 0) * $rules['own_goal_malus'];
        $score += ($stats['clean_sheet']    ?? 0) * $rules['clean_sheet_bonus'];
        $score += ($stats['penalties_saved'] ?? 0) * $rules['save_penalty_bonus'];

        return round($score, 2);
    }
}
