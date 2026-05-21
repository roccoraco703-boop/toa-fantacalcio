<?php

namespace Modules\Teams\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFantasyTeamsTable extends Migration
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

            'user_id' => [
                'type' => 'INT',
                'unsigned' => true
            ],

            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 150
            ],

            'logo' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true
            ],

            'budget_remaining' => [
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
        $this->forge->createTable('fantasy_teams');
    }

    public function down()
    {
        $this->forge->dropTable('fantasy_teams');
    }
}
