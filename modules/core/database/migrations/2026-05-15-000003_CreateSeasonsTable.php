<?php

namespace Modules\Core\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSeasonsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type' => 'INT',
                'auto_increment' => true,
                'unsigned' => true
            ],

            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 100
            ],

            'active' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0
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
        $this->forge->createTable('seasons');
    }

    public function down()
    {
        $this->forge->dropTable('seasons');
    }
}
