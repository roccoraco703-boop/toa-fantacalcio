<?php

namespace Modules\Matchdays\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSlugToMatchdays extends Migration
{
    public function up()
    {
        $this->forge->addColumn('matchdays', [
            'slug' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
                'after'      => 'number',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('matchdays', 'slug');
    }
}
