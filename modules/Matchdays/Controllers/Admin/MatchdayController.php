<?php

namespace Modules\Matchdays\Controllers\Admin;

use App\Controllers\BaseController;
use Modules\Core\Services\MatchdayService;
use Modules\Matchdays\Models\MatchdayModel;

class MatchdayController extends BaseController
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
            'title'     => 'Gestione Giornate',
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
        $data['slug'] = 'giornata-' . $data['number'];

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
        $data['slug'] = 'giornata-' . $data['number'];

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

    public function complete(int $id)
    {
        MatchdayService::complete($id);
        return redirect()->to('/admin/matchdays')->with('success', 'Giornata completata e classifica calcolata');
    }
}
