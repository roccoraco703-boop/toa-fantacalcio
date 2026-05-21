<?php

namespace Modules\Players\Controllers\Admin;

use App\Controllers\BaseController;
use Modules\Players\Models\PlayerModel;

class PlayerController extends BaseController
{
    protected $model;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->model = new PlayerModel();
    }

    public function index()
    {
        return view('Modules\Players\Views\index', [
            'title'   => 'Gestione Giocatori',
            'players' => $this->model->findAll(),
        ]);
    }

    public function create()
    {
        return view('Modules\Players\Views\form', [
            'title'  => 'Nuovo Giocatore',
            'player' => null,
        ]);
    }

    public function store()
    {
        $data = $this->request->getPost();

        if (!$this->model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/players')->with('success', 'Giocatore creato');
    }

    public function edit(int $id)
    {
        return view('Modules\Players\Views\form', [
            'title'  => 'Modifica Giocatore',
            'player' => $this->model->find($id),
        ]);
    }

    public function update(int $id)
    {
        $data = $this->request->getPost();

        if (!$this->model->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/players')->with('success', 'Giocatore aggiornato');
    }

    public function delete(int $id)
    {
        $this->model->delete($id);
        return redirect()->to('/admin/players')->with('success', 'Giocatore eliminato');
    }
}
