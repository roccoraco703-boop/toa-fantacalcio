<?php

namespace Modules\Lineups\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLineupPlayersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type' => 'INT',
                'auto_increment' => true,
                'unsigned' => true
            ],

            'lineup_id' => [
                'type' => 'INT',
                'unsigned' => true
            ],

            'player_id' => [
                'type' => 'INT',
                'unsigned' => true
            ],

            'position' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
                'null' => true
            ],

            'starter' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 1
            ],

        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('lineup_id', 'lineups', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('player_id', 'players', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('lineup_players');
    }

    public function down()
    {
        $this->forge->dropTable('lineup_players');
    }
}
