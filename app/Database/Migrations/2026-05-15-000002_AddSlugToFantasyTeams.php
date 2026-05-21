<?php

namespace Modules\Teams\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSlugToFantasyTeams extends Migration
{
    public function up()
    {
        $this->forge->addColumn('fantasy_teams', [
            'slug' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
                'after'      => 'name',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('fantasy_teams', 'slug');
    }
}
