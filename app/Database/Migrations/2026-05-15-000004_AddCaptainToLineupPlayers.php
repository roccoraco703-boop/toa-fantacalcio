<?php

namespace Engine\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCaptainToLineupPlayers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('lineup_players', [
            'is_captain'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'starter'],
            'is_vice_captain' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'is_captain'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('lineup_players', 'is_captain');
        $this->forge->dropColumn('lineup_players', 'is_vice_captain');
    }
}
