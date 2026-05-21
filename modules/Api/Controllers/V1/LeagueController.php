<?php

namespace Modules\Api\Controllers\V1;

use Modules\Api\Controllers\BaseApiController;
use Modules\Api\Resources\LeagueResource;
use Modules\Leagues\Models\LeagueModel;

class LeagueController extends BaseApiController
{
    protected $model;

    public function __construct()
    {
        $this->model = new LeagueModel();
    }

    public function index()
    {
        $page    = (int) ($this->request->getGet('page') ?? 1);
        $perPage = (int) ($this->request->getGet('per_page') ?? 20);
        $total   = $this->model->countAllResults(false);

        $leagues = $this->model->orderBy('id', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->findAll();

        return $this->paginated(
            LeagueResource::collection($leagues),
            $page,
            $total,
            $perPage
        );
    }

    public function show(int $id)
    {
        $league = $this->model->find($id);
        if (!$league) {
            return $this->error('League not found', [], 404);
        }

        return $this->success(LeagueResource::toArray($league));
    }

    public function create()
    {
        $data = $this->request->getPost();
        $id   = $this->model->insert($data);

        return $this->success(['id' => (int) $id], 'League created', 201);
    }

    public function update(int $id)
    {
        $league = $this->model->find($id);
        if (!$league) {
            return $this->error('League not found', [], 404);
        }

        $this->model->update($id, $this->request->getRawInput());
        return $this->success(LeagueResource::toArray($this->model->find($id)), 'League updated');
    }

    public function delete(int $id)
    {
        $league = $this->model->find($id);
        if (!$league) {
            return $this->error('League not found', [], 404);
        }

        $this->model->delete($id);
        return $this->success([], 'League deleted');
    }
}
