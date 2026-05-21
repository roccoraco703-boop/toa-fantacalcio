<?php

namespace Modules\Players\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePlayerImportsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type' => 'INT',
                'auto_increment' => true,
                'unsigned' => true
            ],

            'provider' => [
                'type' => 'VARCHAR',
                'constraint' => 50
            ],

            'file_path' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true
            ],

            'records_count' => [
                'type' => 'INT',
                'default' => 0
            ],

            'status' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'default' => 'pending'
            ],

            'log' => [
                'type' => 'TEXT',
                'null' => true
            ],

            'imported_at' => [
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
        $this->forge->createTable('players_imports');
    }

    public function down()
    {
        $this->forge->dropTable('players_imports');
    }
}
