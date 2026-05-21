<?php

namespace Engine\Models;

use CodeIgniter\Model;

class FantasyRuleModel extends Model
{
    protected $table      = 'fantasy_rules';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'league_id',
        'goal_bonus',
        'assist_bonus',
        'yellow_card_malus',
        'red_card_malus',
        'penalty_scored_bonus',
        'penalty_missed_malus',
        'own_goal_malus',
        'clean_sheet_bonus',
        'save_penalty_bonus',
        'defense_modifier',
        'base_points_goal',
        'captain_bonus',
    ];
    protected $returnType = 'array';
    protected $useTimestamps = true;

    /**
     * Recupera le regole per una lega, creando quelle default se non esistono.
     */
    public function getByLeague(int $leagueId): array
    {
        $row = $this->where('league_id', $leagueId)->first();

        if (!$row) {
            $data = ['league_id' => $leagueId];
            $this->insert($data);
            $row = $this->find($this->getInsertID());
        }

        return $row;
    }
}
