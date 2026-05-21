<?php

namespace Modules\Matchdays\Controllers;

use App\Controllers\BaseController;
use Modules\Matchdays\Models\MatchdayModel;

class Matchdays extends BaseController
{
    protected $model;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->model = new MatchdayModel();
    }

    public function index()
    {
        return view('Modules\Matchdays\Views\index', [
            'title'     => 'Giornate',
            'matchdays' => $this->model->findAll(),
        ]);
    }

    public function create()
    {
        return view('Modules\Matchdays\Views\form', [
            'title'    => 'Nuova Giornata',
            'matchday' => null,
        ]);
    }

    public function store()
    {
        $data = $this->request->getPost();

        if (!$this->model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/matchdays')->with('success', 'Giornata creata');
    }

    public function edit(int $id)
    {
        return view('Modules\Matchdays\Views\form', [
            'title'    => 'Modifica Giornata',
            'matchday' => $this->model->find($id),
        ]);
    }

    public function update(int $id)
    {
        $data = $this->request->getPost();

        if (!$this->model->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/matchdays')->with('success', 'Giornata aggiornata');
    }

    public function delete(int $id)
    {
        $this->model->delete($id);
        return redirect()->to('/admin/matchdays')->with('success', 'Giornata eliminata');
    }

    /**
     * Pagina frontend elenco giornate.
     */
    public function list()
    {
        return view('Modules\Matchdays\Views\list', [
            'title'     => 'Tutte le Giornate',
            'matchdays' => $this->model->orderBy('number', 'DESC')->findAll(),
        ]);
    }

    /**
     * Pagina frontend dettaglio giornata.
     */
    public function detail(string $slug)
    {
        $matchday = $this->model->where('slug', $slug)->first();

        if (!$matchday) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Giornata non trovata');
        }

        return view('Modules\Matchdays\Views\detail', [
            'title'    => 'Giornata ' . $matchday['number'],
            'matchday' => $matchday,
        ]);
    }
}
