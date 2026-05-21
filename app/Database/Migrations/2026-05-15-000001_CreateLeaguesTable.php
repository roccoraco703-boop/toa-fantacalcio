<?php

namespace Modules\Leagues\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLeaguesTable extends Migration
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
                'constraint' => 150
            ],

            'slug' => [
                'type' => 'VARCHAR',
                'constraint' => 150
            ],

            'season' => [
                'type' => 'VARCHAR',
                'constraint' => 20
            ],

            'max_teams' => [
                'type' => 'INT',
                'default' => 10
            ],

            'budget' => [
                'type' => 'INT',
                'default' => 500
            ],

            'status' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'default' => 'draft'
            ],

            'created_by' => [
                'type' => 'INT'
            ],

            'created_at DATETIME NULL',
            'updated_at DATETIME NULL'

        ]);

        $this->forge->addKey('id', true);

        $this->forge->createTable('leagues');
    }

    public function down()
    {
        $this->forge->dropTable('leagues');
    }
}
