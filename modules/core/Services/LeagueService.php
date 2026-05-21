<?php

namespace Modules\Core\Services;

use Modules\Leagues\Models\LeagueModel;

class LeagueService
{
    /**
     * Crea una nuova lega con impostazioni di default.
     */
    public static function create(array $data): int|false
    {
        $model = new LeagueModel();

        $data['slug'] = url_title($data['name'], '-', true);

        if (!isset($data['max_teams'])) {
            $data['max_teams'] = 10;
        }

        if (!isset($data['budget'])) {
            $data['budget'] = 500;
        }

        if (!isset($data['status'])) {
            $data['status'] = 'draft';
        }

        return $model->insert($data);
    }

    /**
     * Restituisce le leghe attive.
     */
    public static function active(): array
    {
        $model = new LeagueModel();

        return $model->where('status', 'active')->findAll();
    }

    /**
     * Cambia lo stato di una lega.
     */
    public static function setStatus(int $leagueId, string $status): bool
    {
        $model = new LeagueModel();

        return (bool) $model->update($leagueId, ['status' => $status]);
    }
}
