<?php

namespace Modules\Realtime\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRealtimeScoresTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'fixture_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'home_live_points'   => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'away_live_points'   => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'home_live_goals'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'away_live_goals'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('fixture_id');
        $this->forge->createTable('realtime_scores');
    }

    public function down(): void
    {
        $this->forge->dropTable('realtime_scores', true);
    }
}
