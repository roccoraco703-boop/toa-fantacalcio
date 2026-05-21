<?php

namespace Modules\Core\Controllers\Admin;

use App\Controllers\BaseController;
use Modules\Core\Models\SeasonModel;

class SeasonController extends BaseController
{
    protected $model;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->model = new SeasonModel();
    }

    public function index()
    {
        return view('Modules\Core\Views\Admin\seasons\index', [
            'title'   => 'Stagioni',
            'seasons' => $this->model->findAll(),
        ]);
    }

    public function create()
    {
        return view('Modules\Core\Views\Admin\seasons\form', [
            'title'  => 'Nuova Stagione',
            'season' => null,
        ]);
    }

    public function store()
    {
        $data = $this->request->getPost();

        if (!$this->model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/seasons')->with('success', 'Stagione creata');
    }

    public function edit(int $id)
    {
        return view('Modules\Core\Views\Admin\seasons\form', [
            'title'  => 'Modifica Stagione',
            'season' => $this->model->find($id),
        ]);
    }

    public function update(int $id)
    {
        $data = $this->request->getPost();

        if (!$this->model->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/seasons')->with('success', 'Stagione aggiornata');
    }

    public function delete(int $id)
    {
        $this->model->delete($id);
        return redirect()->to('/admin/seasons')->with('success', 'Stagione eliminata');
    }

    public function activate(int $id)
    {
        // Disattiva tutte le stagioni
        $this->model->where('active', 1)->set(['active' => 0])->update();

        // Attiva la stagione selezionata
        $this->model->update($id, ['active' => 1]);

        return redirect()->to('/admin/seasons')->with('success', 'Stagione attivata');
    }
}
