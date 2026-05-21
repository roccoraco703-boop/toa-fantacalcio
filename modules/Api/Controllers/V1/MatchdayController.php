<?php

namespace Modules\Api\Controllers\V1;

use Modules\Api\Controllers\BaseApiController;
use Modules\Api\Resources\MatchdayResource;
use Modules\Matchdays\Models\MatchdayModel;
use Modules\Matchdays\Models\FixtureModel;

class MatchdayController extends BaseApiController
{
    protected $model;
    protected $fixtureModel;

    public function __construct()
    {
        $this->model        = new MatchdayModel();
        $this->fixtureModel = new FixtureModel();
    }

    public function index()
    {
        $leagueId = (int) ($this->request->getGet('league_id') ?? 0);
        $builder  = $leagueId ? $this->model->where('league_id', $leagueId) : $this->model;

        $matchdays = $builder->orderBy('number', 'ASC')->findAll();
        return $this->success(MatchdayResource::collection($matchdays));
    }

    public function show(int $id)
    {
        $matchday = $this->model->find($id);
        if (!$matchday) {
            return $this->error('Matchday not found', [], 404);
        }

        $fixtures = $this->fixtureModel->where('matchday_id', $id)->findAll();

        return $this->success([
            ...MatchdayResource::toArray($matchday),
            'fixtures' => $fixtures,
        ]);
    }

    public function fixtures()
    {
        $matchdayId = (int) ($this->request->getGet('matchday_id') ?? 0);
        $builder    = $matchdayId ? $this->fixtureModel->where('matchday_id', $matchdayId) : $this->fixtureModel;
        return $this->success($builder->findAll());
    }
}
