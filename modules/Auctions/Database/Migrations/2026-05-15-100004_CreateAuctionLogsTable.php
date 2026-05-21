<?php

namespace Modules\Auctions\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAuctionLogsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'auction_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'type'       => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'payload'    => ['type' => 'JSON', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('auction_id');
        $this->forge->addKey('type');
        $this->forge->createTable('auction_logs');
    }

    public function down(): void
    {
        $this->forge->dropTable('auction_logs', true);
    }
}
