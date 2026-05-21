<?php

namespace Modules\Admin\Controllers;

use App\Controllers\BaseController;

class UserController extends BaseController
{
    public function index()
    {
        $users = model('CodeIgniter\Shield\Models\UserModel')->findAll();

        return view('Modules\Admin\Views\users', [
            'title' => 'Utenti',
            'users' => $users,
        ]);
    }

    public function create()
    {
        return view('Modules\Admin\Views\user_form', [
            'title' => 'Nuovo Utente',
        ]);
    }

    public function store()
    {
        $users = auth()->getProvider();
        $user = new \CodeIgniter\Shield\Entities\User([
            'email'    => $this->request->getPost('email'),
            'username' => $this->request->getPost('username'),
            'password' => $this->request->getPost('password'),
        ]);
        $users->save($user);
        return redirect()->to('/admin/users');
    }

    public function edit(int $id)
    {
        $users = model('CodeIgniter\Shield\Models\UserModel');
        $user  = $users->find($id);

        return view('Modules\Admin\Views\user_form', [
            'title' => 'Modifica Utente',
            'user'  => $user,
        ]);
    }

    public function update(int $id)
    {
        $users = model('CodeIgniter\Shield\Models\UserModel');
        $data  = [
            'email'    => $this->request->getPost('email'),
            'username' => $this->request->getPost('username'),
        ];
        if ($this->request->getPost('password')) {
            $data['password_hash'] = \CodeIgniter\Shield\Authentication\Passwords::hash($this->request->getPost('password'));
        }
        $users->update($id, $data);
        return redirect()->to('/admin/users');
    }

    public function delete(int $id)
    {
        model('CodeIgniter\Shield\Models\UserModel')->delete($id);
        return redirect()->to('/admin/users');
    }
}
