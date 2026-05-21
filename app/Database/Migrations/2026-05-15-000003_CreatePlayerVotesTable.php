<?php

namespace Modules\Matchdays\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePlayerVotesTable extends Migration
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

            'player_id' => [
                'type' => 'INT',
                'unsigned' => true
            ],

            'vote' => [
                'type' => 'DECIMAL',
                'constraint' => '4,2',
                'default' => 0
            ],

            'goals' => [
                'type' => 'INT',
                'default' => 0
            ],

            'assists' => [
                'type' => 'INT',
                'default' => 0
            ],

            'yellow_cards' => [
                'type' => 'INT',
                'default' => 0
            ],

            'red_cards' => [
                'type' => 'INT',
                'default' => 0
            ],

            'clean_sheet' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0
            ],

            'bonus' => [
                'type' => 'INT',
                'default' => 0
            ],

            'malus' => [
                'type' => 'INT',
                'default' => 0
            ],

            'final_score' => [
                'type' => 'DECIMAL',
                'constraint' => '5,2',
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
        $this->forge->addForeignKey('matchday_id', 'matchdays', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('player_id', 'players', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('player_votes');
    }

    public function down()
    {
        $this->forge->dropTable('player_votes');
    }
}
