<?php

namespace Modules\Players\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePlayersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type' => 'INT',
                'auto_increment' => true,
                'unsigned' => true
            ],

            'external_id' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true
            ],

            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 150
            ],

            'team' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true
            ],

            'role' => [
                'type' => 'VARCHAR',
                'constraint' => 1,
                'default' => 'P'
            ],

            'price' => [
                'type' => 'INT',
                'default' => 0
            ],

            'injured' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0
            ],

            'photo' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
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
        $this->forge->createTable('players');
    }

    public function down()
    {
        $this->forge->dropTable('players');
    }
}
