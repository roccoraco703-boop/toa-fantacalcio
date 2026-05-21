<?php

namespace Modules\Transfers\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransfersTable extends Migration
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

            'player_id' => [
                'type' => 'INT',
                'unsigned' => true
            ],

            'type' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'default' => 'buy'
            ],

            'amount' => [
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
        $this->forge->addForeignKey('player_id', 'players', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('transfers');
    }

    public function down()
    {
        $this->forge->dropTable('transfers');
    }
}
