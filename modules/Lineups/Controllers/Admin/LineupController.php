<?php

namespace Modules\Lineups\Controllers\Admin;

use App\Controllers\BaseController;
use Modules\Core\Services\LineupService;
use Modules\Lineups\Models\LineupModel;
use Modules\Lineups\Models\LineupPlayerModel;

class LineupController extends BaseController
{
    protected $model;
    protected $lineupPlayerModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->model           = new LineupModel();
        $this->lineupPlayerModel = new LineupPlayerModel();
    }

    public function index()
    {
        return view('Modules\Lineups\Views\index', [
            'title'   => 'Gestione Formazioni',
            'lineups' => $this->model->findAll(),
        ]);
    }

    public function create()
    {
        return view('Modules\Lineups\Views\form', [
            'title'  => 'Nuova Formazione',
            'lineup' => null,
        ]);
    }

    public function store()
    {
        $data = $this->request->getPost();

        if (!$this->model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/lineups')->with('success', 'Formazione creata');
    }

    public function edit(int $id)
    {
        return view('Modules\Lineups\Views\form', [
            'title'  => 'Modifica Formazione',
            'lineup' => $this->model->find($id),
        ]);
    }

    public function update(int $id)
    {
        $data = $this->request->getPost();

        if (!$this->model->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/lineups')->with('success', 'Formazione aggiornata');
    }

    public function delete(int $id)
    {
        $this->model->delete($id);
        return redirect()->to('/admin/lineups')->with('success', 'Formazione eliminata');
    }

    public function calculateScore(int $id)
    {
        $score = LineupService::calculateScore($id);
        return redirect()->to('/admin/lineups')->with('success', "Punteggio calcolato: {$score}");
    }
}
