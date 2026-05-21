<?php

namespace Engine\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFantasyRulesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'league_id'           => ['type' => 'INT', 'unsigned' => true],
            'goal_bonus'          => ['type' => 'DECIMAL', 'constraint' => '4,1', 'default' => 3.0],
            'assist_bonus'        => ['type' => 'DECIMAL', 'constraint' => '4,1', 'default' => 1.0],
            'yellow_card_malus'   => ['type' => 'DECIMAL', 'constraint' => '4,1', 'default' => -0.5],
            'red_card_malus'      => ['type' => 'DECIMAL', 'constraint' => '4,1', 'default' => -1.0],
            'penalty_scored_bonus'=> ['type' => 'DECIMAL', 'constraint' => '4,1', 'default' => 2.0],
            'penalty_missed_malus'=> ['type' => 'DECIMAL', 'constraint' => '4,1', 'default' => -3.0],
            'own_goal_malus'      => ['type' => 'DECIMAL', 'constraint' => '4,1', 'default' => -2.0],
            'clean_sheet_bonus'   => ['type' => 'DECIMAL', 'constraint' => '4,1', 'default' => 1.0],
            'save_penalty_bonus'  => ['type' => 'DECIMAL', 'constraint' => '4,1', 'default' => 3.0],
            'defense_modifier'    => ['type' => 'DECIMAL', 'constraint' => '4,2', 'default' => 1.0],
            'base_points_goal'    => ['type' => 'DECIMAL', 'constraint' => '4,1', 'default' => 6.0],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('league_id');
        $this->forge->addForeignKey('league_id', 'leagues', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('fantasy_rules');
    }

    public function down()
    {
        $this->forge->dropTable('fantasy_rules');
    }
}
