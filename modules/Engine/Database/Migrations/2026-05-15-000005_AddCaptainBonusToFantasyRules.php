<?php

namespace Engine\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCaptainBonusToFantasyRules extends Migration
{
    public function up()
    {
        $this->forge->addColumn('fantasy_rules', [
            'captain_bonus' => ['type' => 'DECIMAL', 'constraint' => '4,1', 'default' => 0.5, 'after' => 'base_points_goal'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('fantasy_rules', 'captain_bonus');
    }
}
