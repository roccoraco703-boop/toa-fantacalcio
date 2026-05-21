<?php

namespace Modules\Auctions\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAuctionsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'league_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'name'             => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
            'status'           => ['type' => 'ENUM', 'constraint' => ['pending', 'live', 'paused', 'completed'], 'default' => 'pending', 'null' => false],
            'type'             => ['type' => 'ENUM', 'constraint' => ['classic', 'random', 'silent'], 'default' => 'classic', 'null' => false],
            'current_player_id'=> ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'current_bid'      => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0, 'null' => false],
            'current_team_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'started_at'       => ['type' => 'DATETIME', 'null' => true],
            'ended_at'         => ['type' => 'DATETIME', 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('league_id');
        $this->forge->addKey('status');
        $this->forge->createTable('auctions');
    }

    public function down(): void
    {
        $this->forge->dropTable('auctions', true);
    }
}
