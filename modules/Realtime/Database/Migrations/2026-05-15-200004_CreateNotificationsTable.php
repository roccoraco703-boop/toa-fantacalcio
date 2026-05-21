<?php

namespace Modules\Realtime\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNotificationsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'type'       => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'title'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
            'message'    => ['type' => 'TEXT', 'null' => true],
            'payload'    => ['type' => 'JSON', 'null' => true],
            'read_at'    => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('user_id');
        $this->forge->addKey('type');
        $this->forge->addKey('read_at');
        $this->forge->createTable('notifications');
    }

    public function down(): void
    {
        $this->forge->dropTable('notifications', true);
    }
}
