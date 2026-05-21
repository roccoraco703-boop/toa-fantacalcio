<?php

namespace Modules\Admin\Controllers;

use App\Controllers\BaseController;

class MenuController extends BaseController
{
    public function index()
    {
        $menuModel = new \Modules\Core\Models\MenuModel();
        $menus = $menuModel->findAll();

        return view('Modules\Admin\Views\menus', [
            'title' => 'Menu',
            'menus' => $menus,
        ]);
    }

    public function create()
    {
        return view('Modules\Admin\Views\menu_form', [
            'title' => 'Nuovo Menu',
        ]);
    }

    public function store()
    {
        $menuModel = new \Modules\Core\Models\MenuModel();
        $menuModel->insert([
            'title'      => $this->request->getPost('title'),
            'url'        => $this->request->getPost('url'),
            'position'   => $this->request->getPost('position'),
            'sort_order' => $this->request->getPost('sort_order') ?? 0,
        ]);
        return redirect()->to('/admin/menus');
    }

    public function edit(int $id)
    {
        $menuModel = new \Modules\Core\Models\MenuModel();
        $menu = $menuModel->find($id);

        return view('Modules\Admin\Views\menu_form', [
            'title' => 'Modifica Menu',
            'menu'  => $menu,
        ]);
    }

    public function update(int $id)
    {
        $menuModel = new \Modules\Core\Models\MenuModel();
        $menuModel->update($id, [
            'title'      => $this->request->getPost('title'),
            'url'        => $this->request->getPost('url'),
            'position'   => $this->request->getPost('position'),
            'sort_order' => $this->request->getPost('sort_order') ?? 0,
        ]);
        return redirect()->to('/admin/menus');
    }

    public function delete(int $id)
    {
        $menuModel = new \Modules\Core\Models\MenuModel();
        $menuModel->delete($id);
        return redirect()->to('/admin/menus');
    }
}
