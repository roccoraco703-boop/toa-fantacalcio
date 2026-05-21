<?php

namespace Modules\Auctions\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAuctionsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'league_id'       => ['type' => 'INT', 'unsigned' => true],
            'name'            => ['type' => 'VARCHAR', 'constraint' => 255],
            'type'            => ['type' => 'ENUM', 'constraint' => ['initial', 'midseason', 'repair'], 'default' => 'initial'],
            'status'          => ['type' => 'ENUM', 'constraint' => ['draft', 'active', 'paused', 'completed'], 'default' => 'draft'],
            'budget_per_team' => ['type' => 'INT', 'unsigned' => true, 'default' => 500],
            'max_players'     => ['type' => 'INT', 'unsigned' => true, 'default' => 25],
            'started_at'      => ['type' => 'DATETIME', 'null' => true],
            'ended_at'        => ['type' => 'DATETIME', 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('league_id');
        $this->forge->addKey('status');
        $this->forge->createTable('auctions');
    }

    public function down()
    {
        $this->forge->dropTable('auctions');
    }
}
