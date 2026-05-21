<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Modules\Core\Models\SettingModel;

class ConfigSeeder extends Seeder
{
    public function run()
    {
        $model = new SettingModel();

        $defaults = [
            'site_name'       => 'TOA Fantacalcio',
            'active_theme'    => 'frontend',
            'timezone'        => 'Europe/Rome',
            'site_logo'       => '/assets/logo.png',
            'primary_color'   => '#dd4814',
            'secondary_color' => '#333333',
        ];

        foreach ($defaults as $key => $value) {
            if (!$model->where('key', $key)->first()) {
                $model->insert([
                    'key'   => $key,
                    'value' => $value,
                ]);
            }
        }
    }
}
