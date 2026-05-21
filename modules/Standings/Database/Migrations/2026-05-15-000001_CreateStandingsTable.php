<?php

namespace Modules\Standings\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStandingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type' => 'INT',
                'auto_increment' => true,
                'unsigned' => true
            ],

            'league_id' => [
                'type' => 'INT',
                'unsigned' => true
            ],

            'fantasy_team_id' => [
                'type' => 'INT',
                'unsigned' => true
            ],

            'played' => [
                'type' => 'INT',
                'default' => 0
            ],

            'wins' => [
                'type' => 'INT',
                'default' => 0
            ],

            'draws' => [
                'type' => 'INT',
                'default' => 0
            ],

            'losses' => [
                'type' => 'INT',
                'default' => 0
            ],

            'goals_for' => [
                'type' => 'INT',
                'default' => 0
            ],

            'goals_against' => [
                'type' => 'INT',
                'default' => 0
            ],

            'points' => [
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
        $this->forge->addForeignKey('league_id', 'leagues', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('fantasy_team_id', 'fantasy_teams', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('standings');
    }

    public function down()
    {
        $this->forge->dropTable('standings');
    }
}
