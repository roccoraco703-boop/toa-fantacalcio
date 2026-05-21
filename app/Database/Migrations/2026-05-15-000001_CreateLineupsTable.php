<?php

namespace Modules\Lineups\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLineupsTable extends Migration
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

            'fantasy_team_id' => [
                'type' => 'INT',
                'unsigned' => true
            ],

            'status' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'default' => 'draft'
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
        $this->forge->addForeignKey('fantasy_team_id', 'fantasy_teams', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('lineups');
    }

    public function down()
    {
        $this->forge->dropTable('lineups');
    }
}
