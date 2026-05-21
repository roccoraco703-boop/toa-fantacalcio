<?php

namespace Modules\Admin\Controllers;

use App\Controllers\BaseController;

class ModuleController extends BaseController
{
    public function index()
    {
        $modules = model('Modules\Core\Models\ModuleModel')->findAll();
        return view('Modules\Admin\Views\modules', ['title' => 'Moduli', 'modules' => $modules]);
    }
    public function toggle(int $id)
    {
        $model = model('Modules\Core\Models\ModuleModel');
        $mod = $model->find($id);
        $model->update($id, ['status' => ($mod['status'] === 'active' ? 'inactive' : 'active')]);
        return redirect()->to('/admin/modules');
    }
}
