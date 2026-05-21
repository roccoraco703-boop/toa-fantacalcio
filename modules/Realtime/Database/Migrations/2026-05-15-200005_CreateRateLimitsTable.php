<?php

namespace Modules\Realtime\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRateLimitsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'identifier' => ['type' => 'VARCHAR', 'constraint' => 191, 'null' => false],
            'type'       => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'count'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 1],
            'window_start'=> ['type' => 'DATETIME', 'null' => false],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['identifier', 'type']);
        $this->forge->createTable('rate_limits');
    }

    public function down(): void
    {
        $this->forge->dropTable('rate_limits', true);
    }
}
