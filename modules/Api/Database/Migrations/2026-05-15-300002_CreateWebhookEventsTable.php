<?php

namespace Modules\Api\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWebhookEventsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'event'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => false],
            'payload'    => ['type' => 'JSON', 'null' => true],
            'status'     => ['type' => 'ENUM', 'constraint' => ['pending', 'sent', 'failed'], 'default' => 'pending', 'null' => false],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('event');
        $this->forge->addKey('status');
        $this->forge->createTable('webhook_events');
    }

    public function down(): void
    {
        $this->forge->dropTable('webhook_events', true);
    }
}
