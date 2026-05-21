<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDatabaseIndexes extends Migration
{
    public function up()
    {
        $indexes = [
            'fixtures' => ['matchday_id', 'status'],
            'lineups' => ['matchday_id', 'fantasy_team_id'],
            'player_votes' => ['matchday_id', 'player_id'],
            'auctions' => ['league_id', 'status'],
            'players' => ['role', 'team'],
            'standings' => ['league_id', 'fantasy_team_id'],
            'transfers' => ['league_id', 'type'],
        ];

        foreach ($indexes as $table => $columns) {
            if ($this->db->tableExists($table)) {
                foreach ($columns as $column) {
                    $indexName = "idx_{$table}_{$column}";
                    try {
                        $this->db->query("CREATE INDEX {$indexName} ON {$table}({$column})");
                    } catch (\Exception $e) {
                        // Index already exists, continue
                    }
                }
            }
        }
    }

    public function down()
    {
        $this->db->query('DROP INDEX idx_fixtures_matchday_id ON fixtures');
        $this->db->query('DROP INDEX idx_fixtures_status ON fixtures');
        $this->db->query('DROP INDEX idx_lineups_matchday_id ON lineups');
        $this->db->query('DROP INDEX idx_lineups_fantasy_team_id ON lineups');
        $this->db->query('DROP INDEX idx_player_votes_matchday_id ON player_votes');
        $this->db->query('DROP INDEX idx_player_votes_player_id ON player_votes');
        $this->db->query('DROP INDEX idx_auctions_league_id ON auctions');
        $this->db->query('DROP INDEX idx_auctions_status ON auctions');
        $this->db->query('DROP INDEX idx_players_role ON players');
        $this->db->query('DROP INDEX idx_players_team ON players');
        $this->db->query('DROP INDEX idx_standings_league_id ON standings');
        $this->db->query('DROP INDEX idx_standings_fantasy_team_id ON standings');
        $this->db->query('DROP INDEX idx_transfers_league_id ON transfers');
        $this->db->query('DROP INDEX idx_transfers_type ON transfers');
    }
}
