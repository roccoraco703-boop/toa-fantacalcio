<?php

namespace Modules\Admin\Controllers;

use App\Controllers\BaseController;
use Modules\Core\Services\SettingService;

class Settings extends BaseController
{
    public function index()
    {
        $settings = SettingService::all();

        return view('Modules\Admin\Views\settings', [
            'title'    => 'Impostazioni',
            'settings' => $settings,
        ]);
    }

    public function save()
    {
        $data = $this->request->getPost();

        foreach ($data as $key => $value) {
            SettingService::set($key, $value);
        }

        return redirect()->to('/admin/settings')->with('success', 'Impostazioni salvate');
    }
}
