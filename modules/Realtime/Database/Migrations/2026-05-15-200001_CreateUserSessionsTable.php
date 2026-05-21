<?php

namespace Modules\Realtime\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserSessionsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'last_activity' => ['type' => 'DATETIME', 'null' => false],
            'channel'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'ip_address'    => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'status'        => ['type' => 'ENUM', 'constraint' => ['online', 'away', 'offline'], 'default' => 'online', 'null' => false],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('user_id');
        $this->forge->addKey('status');
        $this->forge->addKey('last_activity');
        $this->forge->createTable('user_sessions');
    }

    public function down(): void
    {
        $this->forge->dropTable('user_sessions', true);
    }
}
