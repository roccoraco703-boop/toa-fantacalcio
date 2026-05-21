<?php

namespace Modules\Auctions\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTradePlayersTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'trade_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'player_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'direction' => ['type' => 'ENUM', 'constraint' => ['from', 'to'], 'null' => false],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('trade_id');
        $this->forge->addKey('player_id');
        $this->forge->createTable('trade_players');
    }

    public function down(): void
    {
        $this->forge->dropTable('trade_players', true);
    }
}
