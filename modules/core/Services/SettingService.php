<?php

namespace Modules\Core\Services;

use Modules\Core\Models\SettingModel;

class SettingService
{
    protected static array $cache = [];

    /**
     * Restituisce un valore di configurazione dal DB.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        if (!array_key_exists($key, self::$cache)) {
            $model = new SettingModel();
            $row   = $model->where('key', $key)->first();

            self::$cache[$key] = $row['value'] ?? $default;
        }

        return self::$cache[$key];
    }

    /**
     * Imposta o aggiorna un valore di configurazione.
     */
    public static function set(string $key, mixed $value): bool
    {
        $model = new SettingModel();

        $existing = $model->where('key', $key)->first();

        if ($existing) {
            $result = $model->update($existing['id'], ['value' => $value]);
        } else {
            $result = $model->insert(['key' => $key, 'value' => $value]);
        }

        self::$cache[$key] = $value;

        return (bool) $result;
    }

    /**
     * Carica tutte le impostazioni in cache.
     */
    public static function all(): array
    {
        $model = new SettingModel();
        $rows  = $model->findAll();

        foreach ($rows as $row) {
            self::$cache[$row['key']] = $row['value'];
        }

        return self::$cache;
    }
}
