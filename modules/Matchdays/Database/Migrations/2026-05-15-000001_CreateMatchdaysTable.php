<?php

namespace Modules\Matchdays\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMatchdaysTable extends Migration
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

            'number' => [
                'type' => 'INT',
                'default' => 1
            ],

            'status' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'default' => 'pending'
            ],

            'starts_at' => [
                'type' => 'DATETIME',
                'null' => true
            ],

            'ends_at' => [
                'type' => 'DATETIME',
                'null' => true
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
        $this->forge->createTable('matchdays');
    }

    public function down()
    {
        $this->forge->dropTable('matchdays');
    }
}
