<?php

namespace Modules\Teams\Controllers\Admin;

use App\Controllers\BaseController;
use Modules\Teams\Models\FantasyTeamModel;

class TeamController extends BaseController
{
    protected $model;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->model = new FantasyTeamModel();
    }

    public function index()
    {
        return view('Modules\Teams\Views\index', [
            'title' => 'Gestione Squadre',
            'teams' => $this->model->findAll(),
        ]);
    }

    public function create()
    {
        return view('Modules\Teams\Views\form', [
            'title' => 'Nuova Squadra',
            'team'  => null,
        ]);
    }

    public function store()
    {
        $data = $this->request->getPost();
        $data['slug'] = url_title($data['name'], '-', true);

        if (!$this->model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/teams')->with('success', 'Squadra creata');
    }

    public function edit(int $id)
    {
        return view('Modules\Teams\Views\form', [
            'title' => 'Modifica Squadra',
            'team'  => $this->model->find($id),
        ]);
    }

    public function update(int $id)
    {
        $data = $this->request->getPost();
        $data['slug'] = url_title($data['name'], '-', true);

        if (!$this->model->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/teams')->with('success', 'Squadra aggiornata');
    }

    public function delete(int $id)
    {
        $this->model->delete($id);
        return redirect()->to('/admin/teams')->with('success', 'Squadra eliminata');
    }
}
