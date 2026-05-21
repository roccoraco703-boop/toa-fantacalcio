<?php

namespace Modules\Matchdays\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFixturesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type' => 'INT',
                'auto_increment' => true,
                'unsigned' => true
            ],

            'matchday_id' => [
                'type' => 'INT',
                'unsigned' => true
            ],

            'home_team_id' => [
                'type' => 'INT',
                'unsigned' => true
            ],

            'away_team_id' => [
                'type' => 'INT',
                'unsigned' => true
            ],

            'home_score' => [
                'type' => 'INT',
                'default' => 0
            ],

            'away_score' => [
                'type' => 'INT',
                'default' => 0
            ],

            'status' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'default' => 'scheduled'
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
        $this->forge->addForeignKey('matchday_id', 'matchdays', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('home_team_id', 'fantasy_teams', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('away_team_id', 'fantasy_teams', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('fixtures');
    }

    public function down()
    {
        $this->forge->dropTable('fixtures');
    }
}
