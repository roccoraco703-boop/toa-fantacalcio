<?php

namespace Modules\Api\Resources;

class LeagueResource
{
    public static function toArray(array $league): array
    {
        return [
            'id'          => (int) $league['id'],
            'name'        => $league['name'],
            'slug'        => $league['slug'] ?? null,
            'season'      => $league['season'] ?? null,
            'max_teams'   => (int) ($league['max_teams'] ?? 0),
            'status'      => $league['status'] ?? 'active',
            'created_at'  => $league['created_at'] ?? null,
        ];
    }

    public static function collection(array $leagues): array
    {
        return array_map(fn ($l) => self::toArray($l), $leagues);
    }
}
