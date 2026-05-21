<?php

namespace Modules\Core\Services;

use Modules\Core\Models\MenuModel;

class MenuService
{
    /**
     * Restituisce le voci di menu per una posizione.
     *
     * @return array<int, object>
     */
    public static function get(string $position = 'main'): array
    {
        $model = new MenuModel();

        return $model
            ->where('position', $position)
            ->orderBy('sort_order', 'ASC')
            ->findAll();
    }
}
