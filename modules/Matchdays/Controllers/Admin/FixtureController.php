<?php

namespace Modules\Matchdays\Controllers\Admin;

use App\Controllers\BaseController;
use Modules\Matchdays\Models\FixtureModel;

class FixtureController extends BaseController
{
    protected $model;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->model = new FixtureModel();
    }

    public function index()
    {
        return view('Modules\Matchdays\Views\fixtures\index', [
            'title'    => 'Gestione Partite',
            'fixtures' => $this->model->findAll(),
        ]);
    }

    public function create()
    {
        return view('Modules\Matchdays\Views\fixtures\form', [
            'title'   => 'Nuova Partita',
            'fixture' => null,
        ]);
    }

    public function store()
    {
        $data = $this->request->getPost();

        if (!$this->model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/fixtures')->with('success', 'Partita creata');
    }

    public function edit(int $id)
    {
        return view('Modules\Matchdays\Views\fixtures\form', [
            'title'   => 'Modifica Partita',
            'fixture' => $this->model->find($id),
        ]);
    }

    public function update(int $id)
    {
        $data = $this->request->getPost();

        if (!$this->model->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/fixtures')->with('success', 'Partita aggiornata');
    }

    public function delete(int $id)
    {
        $this->model->delete($id);
        return redirect()->to('/admin/fixtures')->with('success', 'Partita eliminata');
    }
}
