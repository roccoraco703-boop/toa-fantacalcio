<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSecurityTables extends Migration
{
    public function up()
    {
        // blocked_ips
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'ip_address'  => ['type' => 'VARCHAR', 'constraint' => 45],
            'reason'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'blocked_until' => ['type' => 'DATETIME', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('ip_address');
        $this->forge->createTable('blocked_ips');

        // failed_logins
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45],
            'username'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'attempts'   => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'last_attempt_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('ip_address');
        $this->forge->createTable('failed_logins');

        // security_logs
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'level'      => ['type' => 'VARCHAR', 'constraint' => 20],
            'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45],
            'user_id'    => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'action'     => ['type' => 'VARCHAR', 'constraint' => 255],
            'message'    => ['type' => 'TEXT', 'null' => true],
            'context'    => ['type' => 'JSON', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('ip_address');
        $this->forge->addKey('level');
        $this->forge->addKey('created_at');
        $this->forge->createTable('security_logs');

        // backup_logs
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'type'       => ['type' => 'VARCHAR', 'constraint' => 50],
            'path'       => ['type' => 'VARCHAR', 'constraint' => 500],
            'status'     => ['type' => 'ENUM', 'constraint' => ['pending','running','success','failed'], 'default' => 'pending'],
            'size'       => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'message'    => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'finished_at'=> ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('type');
        $this->forge->addKey('status');
        $this->forge->createTable('backup_logs');
    }

    public function down()
    {
        $this->forge->dropTable('blocked_ips');
        $this->forge->dropTable('failed_logins');
        $this->forge->dropTable('security_logs');
        $this->forge->dropTable('backup_logs');
    }
}
