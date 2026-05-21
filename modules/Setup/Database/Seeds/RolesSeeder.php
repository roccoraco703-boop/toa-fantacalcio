<?php

namespace Modules\Setup\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run()
    {
        $auth = auth();
        $groups = [
            ['name' => 'admin', 'title' => 'Administrator', 'description' => 'Full admin access'],
            ['name' => 'superadmin', 'title' => 'Super Admin', 'description' => 'System super admin'],
            ['name' => 'user', 'title' => 'User', 'description' => 'Standard user'],
            ['name' => 'manager', 'title' => 'Manager', 'description' => 'League manager'],
        ];

        if ($this->db->tableExists('auth_groups')) {
            $this->db->table('auth_groups')->insertBatch($groups);
        }
    }
}
