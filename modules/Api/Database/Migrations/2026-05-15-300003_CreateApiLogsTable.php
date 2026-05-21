<?php

namespace Modules\Api\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateApiLogsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'endpoint'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
            'method'        => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => false],
            'ip_address'    => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'user_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'request_body'  => ['type' => 'JSON', 'null' => true],
            'response_code' => ['type' => 'INT', 'constraint' => 3, 'unsigned' => true, 'null' => true],
            'duration_ms'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('endpoint');
        $this->forge->addKey('user_id');
        $this->forge->addKey('created_at');
        $this->forge->createTable('api_logs');
    }

    public function down(): void
    {
        $this->forge->dropTable('api_logs', true);
    }
}
