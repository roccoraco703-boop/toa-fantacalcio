<?php

namespace Modules\Setup\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run()
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'TOA Fantacalcio', 'type' => 'string'],
            ['key' => 'theme', 'value' => 'frontend', 'type' => 'string'],
            ['key' => 'admin_theme', 'value' => 'admin', 'type' => 'string'],
            ['key' => 'timezone', 'value' => 'Europe/Rome', 'type' => 'string'],
            ['key' => 'language', 'value' => 'it', 'type' => 'string'],
            ['key' => 'league_default_budget', 'value' => '500', 'type' => 'int'],
            ['key' => 'max_players_per_team', 'value' => '25', 'type' => 'int'],
            ['key' => 'season', 'value' => '2025/26', 'type' => 'string'],
        ];

        if ($this->db->tableExists('settings')) {
            $this->db->table('settings')->insertBatch($settings);
        }
    }
}
