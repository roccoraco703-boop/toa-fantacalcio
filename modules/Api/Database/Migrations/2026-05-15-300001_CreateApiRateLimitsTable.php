<?php

namespace Modules\Api\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateApiRateLimitsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => false],
            'endpoint'   => ['type' => 'VARCHAR', 'constraint' => 191, 'null' => false],
            'requests'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 1],
            'expires_at' => ['type' => 'DATETIME', 'null' => false],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['ip_address', 'endpoint']);
        $this->forge->addKey('expires_at');
        $this->forge->createTable('api_rate_limits');
    }

    public function down(): void
    {
        $this->forge->dropTable('api_rate_limits', true);
    }
}
