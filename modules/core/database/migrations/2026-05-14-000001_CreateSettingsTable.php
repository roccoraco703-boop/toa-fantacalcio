<?php

namespace Modules\Core\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSettingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],

            'key' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],

            'value' => [
                'type' => 'TEXT',
                'null' => true,
            ],

            'created_at DATETIME NULL',
            'updated_at DATETIME NULL',

        ]);

        $this->forge->addKey('id', true);

        $this->forge->createTable('settings');
    }

    public function down()
    {
        $this->forge->dropTable('settings');
    }
}