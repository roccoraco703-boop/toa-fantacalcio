<?php

namespace Modules\Auctions\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFreeMarketTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'league_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'status'     => ['type' => 'ENUM', 'constraint' => ['closed', 'open'], 'default' => 'closed', 'null' => false],
            'starts_at'  => ['type' => 'DATETIME', 'null' => true],
            'ends_at'    => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('league_id');
        $this->forge->addKey('status');
        $this->forge->createTable('free_markets');
    }

    public function down(): void
    {
        $this->forge->dropTable('free_markets', true);
    }
}
