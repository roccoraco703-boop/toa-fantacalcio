<?php

namespace Engine\Controllers\Admin;

use App\Controllers\BaseController;
use Engine\Models\FantasyRuleModel;
use Modules\Leagues\Models\LeagueModel;

class FantasyRuleController extends BaseController
{
    protected $model;
    protected $leagueModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->model       = new FantasyRuleModel();
        $this->leagueModel = new LeagueModel();
    }

    public function index()
    {
        $leagues = $this->leagueModel->findAll();

        // Carica regole per ogni lega (crea default se mancanti)
        foreach ($leagues as &$league) {
            $league['rules'] = $this->model->getByLeague($league['id']);
        }

        return view('Engine\Views\Admin\rules\index', [
            'title'   => 'Regole Fantacalcio',
            'leagues' => $leagues,
        ]);
    }

    public function edit(int $leagueId)
    {
        $league = $this->leagueModel->find($leagueId);
        if (!$league) {
            return redirect()->to('/admin/fantasy-rules')->with('error', 'Lega non trovata');
        }

        $rules = $this->model->getByLeague($leagueId);

        return view('Engine\Views\Admin\rules\form', [
            'title'  => 'Regole: ' . $league['name'],
            'league' => $league,
            'rules'  => $rules,
        ]);
    }

    public function update(int $leagueId)
    {
        $data = $this->request->getPost();
        $data['league_id'] = $leagueId;

        // Converte in float tutti i campi regola
        $fields = [
            'goal_bonus', 'assist_bonus', 'yellow_card_malus', 'red_card_malus',
            'penalty_scored_bonus', 'penalty_missed_malus', 'own_goal_malus',
            'clean_sheet_bonus', 'save_penalty_bonus', 'defense_modifier', 'base_points_goal',
            'captain_bonus',
        ];
        foreach ($fields as $f) {
            $data[$f] = (float) str_replace(',', '.', $data[$f] ?? 0);
        }

        $existing = $this->model->where('league_id', $leagueId)->first();

        if ($existing) {
            $this->model->update($existing['id'], $data);
        } else {
            $this->model->insert($data);
        }

        return redirect()->to('/admin/fantasy-rules')->with('success', 'Regole aggiornate');
    }
}
