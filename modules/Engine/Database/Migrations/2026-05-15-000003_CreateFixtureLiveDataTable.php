<?php

namespace Engine\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFixtureLiveDataTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'fixture_id'      => ['type' => 'INT', 'unsigned' => true],
            'home_live_score' => ['type' => 'INT', 'default' => 0],
            'away_live_score' => ['type' => 'INT', 'default' => 0],
            'minute'          => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'status'          => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('fixture_id');
        $this->forge->addKey('status');
        $this->forge->createTable('fixture_live_data');
    }

    public function down()
    {
        $this->forge->dropTable('fixture_live_data');
    }
}
