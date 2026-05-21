<?php

namespace Modules\Leagues\Controllers;

use App\Controllers\BaseController;
use Modules\Leagues\Models\LeagueModel;

class Leagues extends BaseController
{
    protected $model;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->model = new LeagueModel();
    }

    public function index()
    {
        return view('Modules\Leagues\Views\index', [
            'title'   => 'Leghe',
            'leagues' => $this->model->findAll(),
        ]);
    }

    public function create()
    {
        return view('Modules\Leagues\Views\form', [
            'title'  => 'Nuova Lega',
            'league' => null,
        ]);
    }

    public function store()
    {
        $data = $this->request->getPost();
        $data['slug'] = url_title($data['name'], '-', true);

        if (!$this->model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/leagues')->with('success', 'Lega creata');
    }

    public function edit(int $id)
    {
        return view('Modules\Leagues\Views\form', [
            'title'  => 'Modifica Lega',
            'league' => $this->model->find($id),
        ]);
    }

    public function update(int $id)
    {
        $data = $this->request->getPost();
        $data['slug'] = url_title($data['name'], '-', true);

        if (!$this->model->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/leagues')->with('success', 'Lega aggiornata');
    }

    public function delete(int $id)
    {
        $this->model->delete($id);
        return redirect()->to('/admin/leagues')->with('success', 'Lega eliminata');
    }

    /**
     * Pagina frontend elenco leghe.
     */
    public function list()
    {
        return view('Modules\Leagues\Views\list', [
            'title'   => 'Tutte le Leghe',
            'leagues' => $this->model->findAll(),
        ]);
    }

    /**
     * Pagina frontend dettaglio lega.
     */
    public function detail(string $slug)
    {
        $league = $this->model->where('slug', $slug)->first();

        if (!$league) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Lega non trovata');
        }

        return view('Modules\Leagues\Views\detail', [
            'title'  => $league['name'],
            'league' => $league,
        ]);
    }
}
