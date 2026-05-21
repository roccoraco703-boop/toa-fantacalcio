<?php

namespace Modules\Standings\Controllers\Admin;

use App\Controllers\BaseController;
use Modules\Core\Services\StandingService;
use Modules\Standings\Models\StandingModel;

class StandingController extends BaseController
{
    protected $model;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->model = new StandingModel();
    }

    public function index()
    {
        return view('Modules\Standings\Views\index', [
            'title'     => 'Gestione Classifica',
            'standings' => $this->model->findAll(),
        ]);
    }

    public function calculate(int $leagueId)
    {
        StandingService::calculate($leagueId);
        return redirect()->to('/admin/standings')->with('success', 'Classifica ricalcolata');
    }

    public function edit(int $id)
    {
        return view('Modules\Standings\Views\form', [
            'title'    => 'Modifica Classifica',
            'standing' => $this->model->find($id),
        ]);
    }

    public function update(int $id)
    {
        $data = $this->request->getPost();

        if (!$this->model->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/standings')->with('success', 'Classifica aggiornata');
    }

    public function delete(int $id)
    {
        $this->model->delete($id);
        return redirect()->to('/admin/standings')->with('success', 'Record eliminato');
    }
}
