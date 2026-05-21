<?php

namespace Modules\Setup\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CoreSeeder extends Seeder
{
    public function run()
    {
        // Inserisce moduli base
        $modules = [
            ['name' => 'Engine', 'version' => '1.0.0', 'status' => 'active'],
            ['name' => 'Leagues', 'version' => '1.0.0', 'status' => 'active'],
            ['name' => 'Teams', 'version' => '1.0.0', 'status' => 'active'],
            ['name' => 'Players', 'version' => '1.0.0', 'status' => 'active'],
            ['name' => 'Matchdays', 'version' => '1.0.0', 'status' => 'active'],
            ['name' => 'Standings', 'version' => '1.0.0', 'status' => 'active'],
            ['name' => 'Transfers', 'version' => '1.0.0', 'status' => 'active'],
            ['name' => 'Auctions', 'version' => '1.0.0', 'status' => 'active'],
            ['name' => 'Realtime', 'version' => '1.0.0', 'status' => 'active'],
            ['name' => 'Api', 'version' => '1.0.0', 'status' => 'active'],
        ];

        if ($this->db->tableExists('modules')) {
            $this->db->table('modules')->insertBatch($modules);
        }
    }
}
