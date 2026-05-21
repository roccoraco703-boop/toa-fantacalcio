<?php

namespace Modules\Auctions\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReleasesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'fantasy_team_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'player_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'refund_amount'   => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => false],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('fantasy_team_id');
        $this->forge->addKey('player_id');
        $this->forge->createTable('releases');
    }

    public function down(): void
    {
        $this->forge->dropTable('releases', true);
    }
}
