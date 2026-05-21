<?php

namespace Modules\Api\Resources;

class TeamResource
{
    public static function toArray(array $team): array
    {
        return [
            'id'               => (int) $team['id'],
            'league_id'        => (int) ($team['league_id'] ?? 0),
            'name'             => $team['name'],
            'slug'             => $team['slug'] ?? null,
            'logo'             => $team['logo'] ?? null,
            'budget_remaining' => (float) ($team['budget_remaining'] ?? 0),
            'points'           => (int) ($team['points'] ?? 0),
            'created_at'       => $team['created_at'] ?? null,
        ];
    }

    public static function collection(array $teams): array
    {
        return array_map(fn ($t) => self::toArray($t), $teams);
    }
}
