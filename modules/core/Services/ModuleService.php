<?php

namespace Modules\Core\Services;

use Modules\Core\Models\ModuleModel;

class ModuleService
{
    /**
     * Verifica se un modulo è attivo.
     */
    public static function isEnabled(string $slug): bool
    {
        $model = new ModuleModel();
        $row   = $model->where('slug', $slug)->first();

        return $row && (int) $row['enabled'] === 1;
    }

    /**
     * Restituisce tutti i moduli attivi.
     *
     * @return list<array<string, mixed>>
     */
    public static function active(): array
    {
        $model = new ModuleModel();

        return $model
            ->where('enabled', 1)
            ->findAll();
    }

    /**
     * Attiva/disattiva un modulo.
     */
    public static function toggle(string $slug): bool
    {
        $model = new ModuleModel();
        $row   = $model->where('slug', $slug)->first();

        if (!$row) {
            return false;
        }

        return (bool) $model->update($row['id'], [
            'enabled' => (int) $row['enabled'] === 1 ? 0 : 1,
        ]);
    }
}
