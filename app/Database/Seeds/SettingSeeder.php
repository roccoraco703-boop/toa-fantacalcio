<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Modules\Core\Models\SettingModel;

class SettingSeeder extends Seeder
{
    public function run()
    {
        $model = new SettingModel();

        $model->insert([
            'key'   => 'site_name',
            'value' => 'TOA Fantacalcio',
        ]);
    }
}
