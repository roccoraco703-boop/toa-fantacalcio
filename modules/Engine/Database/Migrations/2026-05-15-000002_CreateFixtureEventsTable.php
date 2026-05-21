<?php

namespace Engine\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFixtureEventsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'fixture_id'  => ['type' => 'INT', 'unsigned' => true],
            'minute'      => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'event_type'  => ['type' => 'VARCHAR', 'constraint' => 30],
            'player_id'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'description' => ['type' => 'TEXT', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('fixture_id');
        $this->forge->addKey('event_type');
        $this->forge->createTable('fixture_events');
    }

    public function down()
    {
        $this->forge->dropTable('fixture_events');
    }
}
