<?php

namespace Modules\Api\Controllers\V1;

use Modules\Api\Controllers\BaseApiController;
use Modules\Api\Resources\TeamResource;
use Modules\Teams\Models\FantasyTeamModel;
use Modules\Teams\Models\FantasyTeamPlayerModel;

class TeamController extends BaseApiController
{
    protected $model;
    protected $playerModel;

    public function __construct()
    {
        $this->model       = new FantasyTeamModel();
        $this->playerModel = new FantasyTeamPlayerModel();
    }

    public function index()
    {
        $leagueId = (int) ($this->request->getGet('league_id') ?? 0);
        $builder  = $leagueId ? $this->model->where('league_id', $leagueId) : $this->model;

        $teams = $builder->findAll();
        return $this->success(TeamResource::collection($teams));
    }

    public function show(int $id)
    {
        $team = $this->model->find($id);
        if (!$team) {
            return $this->error('Team not found', [], 404);
        }

        return $this->success(TeamResource::toArray($team));
    }

    public function players(int $id)
    {
        $players = $this->playerModel
            ->where('fantasy_team_id', $id)
            ->findAll();

        return $this->success($players);
    }
}
