<?php

namespace Engine\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPointsToFixtures extends Migration
{
    public function up()
    {
        $this->forge->addColumn('fixtures', [
            'home_points' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 0, 'after' => 'home_score'],
            'away_points' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 0, 'after' => 'away_score'],
            'processed'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'status'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('fixtures', 'home_points');
        $this->forge->dropColumn('fixtures', 'away_points');
        $this->forge->dropColumn('fixtures', 'processed');
    }
}
