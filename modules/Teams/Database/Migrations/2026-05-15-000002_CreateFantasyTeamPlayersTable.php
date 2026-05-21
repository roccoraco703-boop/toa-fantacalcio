<?php

namespace Modules\Teams\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFantasyTeamPlayersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type' => 'INT',
                'auto_increment' => true,
                'unsigned' => true
            ],

            'fantasy_team_id' => [
                'type' => 'INT',
                'unsigned' => true
            ],

            'player_id' => [
                'type' => 'INT',
                'unsigned' => true
            ],

            'purchase_price' => [
                'type' => 'INT',
                'default' => 0
            ],

            'created_at' => [
                'type' => 'DATETIME',
                'null' => true
            ],

            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true
            ],

        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('fantasy_team_id', 'fantasy_teams', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('player_id', 'players', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('fantasy_team_players');
    }

    public function down()
    {
        $this->forge->dropTable('fantasy_team_players');
    }
}
