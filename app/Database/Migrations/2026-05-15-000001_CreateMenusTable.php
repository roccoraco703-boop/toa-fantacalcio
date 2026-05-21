<?php

namespace Modules\Core\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMenusTable extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type' => 'INT',
                'auto_increment' => true
            ],

            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 100
            ],

            'url' => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],

            'position' => [
                'type' => 'VARCHAR',
                'constraint' => 50
            ],

            'sort_order' => [
                'type' => 'INT',
                'default' => 0
            ]

        ]);

        $this->forge->addKey('id', true);

        $this->forge->createTable('menus');
    }

    public function down()
    {
        $this->forge->dropTable('menus');
    }
}
