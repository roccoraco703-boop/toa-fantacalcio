<?php

namespace Modules\Auctions\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAuctionPlayersTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'auction_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'player_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'status'        => ['type' => 'ENUM', 'constraint' => ['waiting', 'active', 'sold', 'unsold'], 'default' => 'waiting', 'null' => false],
            'sold_to_team_id'=> ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'sold_price'    => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'sort_order'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0, 'null' => false],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('auction_id');
        $this->forge->addKey(['auction_id', 'player_id'], false, true);
        $this->forge->addKey('status');
        $this->forge->createTable('auction_players');
    }

    public function down(): void
    {
        $this->forge->dropTable('auction_players', true);
    }
}
