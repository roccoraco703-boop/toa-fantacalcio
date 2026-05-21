<?php

namespace Modules\Leagues\Controllers\Admin;

use App\Controllers\BaseController;
use Modules\Core\Services\LeagueService;
use Modules\Leagues\Models\LeagueModel;

class LeagueController extends BaseController
{
    protected $model;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->model = new LeagueModel();
    }

    public function index()
    {
        return view('Modules\Leagues\Views\Admin\index', [
            'title'   => 'Gestione Leghe',
            'leagues' => $this->model->findAll(),
        ]);
    }

    public function create()
    {
        return view('Modules\Leagues\Views\Admin\form', [
            'title'  => 'Nuova Lega',
            'league' => null,
        ]);
    }

    public function store()
    {
        $data = $this->request->getPost();

        $id = LeagueService::create($data);

        if (!$id) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/leagues')->with('success', 'Lega creata');
    }

    public function edit(int $id)
    {
        return view('Modules\Leagues\Views\Admin\form', [
            'title'  => 'Modifica Lega',
            'league' => $this->model->find($id),
        ]);
    }

    public function update(int $id)
    {
        $data = $this->request->getPost();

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
}
