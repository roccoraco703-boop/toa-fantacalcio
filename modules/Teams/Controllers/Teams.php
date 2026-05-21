<?php

namespace Modules\Teams\Controllers;

use App\Controllers\BaseController;
use Modules\Teams\Models\FantasyTeamModel;

class Teams extends BaseController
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
            'title' => 'Squadre',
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

    /**
     * Pagina frontend elenco squadre.
     */
    public function list()
    {
        return view('Modules\Teams\Views\list', [
            'title' => 'Tutte le Squadre',
            'teams' => $this->model->findAll(),
        ]);
    }

    /**
     * Pagina frontend dettaglio squadra.
     */
    public function detail(string $slug)
    {
        $team = $this->model->where('slug', $slug)->first();

        if (!$team) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Squadra non trovata');
        }

        return view('Modules\Teams\Views\detail', [
            'title' => $team['name'],
            'team'  => $team,
        ]);
    }
}
