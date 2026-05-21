<?php

namespace Modules\Auctions\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTradesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'league_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'from_team_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'to_team_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'status'       => ['type' => 'ENUM', 'constraint' => ['pending', 'accepted', 'rejected', 'cancelled'], 'default' => 'pending', 'null' => false],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('league_id');
        $this->forge->addKey('from_team_id');
        $this->forge->addKey('to_team_id');
        $this->forge->addKey('status');
        $this->forge->createTable('trades');
    }

    public function down(): void
    {
        $this->forge->dropTable('trades', true);
    }
}
