<?php

namespace Modules\Auctions\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAuctionBidsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'auction_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'player_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'fantasy_team_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'bid_amount'      => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => false],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('auction_id');
        $this->forge->addKey(['auction_id', 'player_id']);
        $this->forge->addKey('fantasy_team_id');
        $this->forge->createTable('auction_bids');
    }

    public function down(): void
    {
        $this->forge->dropTable('auction_bids', true);
    }
}
