<?php

namespace Modules\Api\Resources;

class MatchdayResource
{
    public static function toArray(array $matchday): array
    {
        return [
            'id'         => (int) $matchday['id'],
            'league_id'  => (int) ($matchday['league_id'] ?? 0),
            'number'     => (int) ($matchday['number'] ?? 0),
            'name'       => $matchday['name'] ?? null,
            'status'     => $matchday['status'] ?? 'pending',
            'starts_at'  => $matchday['starts_at'] ?? null,
            'ends_at'    => $matchday['ends_at'] ?? null,
            'created_at' => $matchday['created_at'] ?? null,
        ];
    }

    public static function collection(array $matchdays): array
    {
        return array_map(fn ($m) => self::toArray($m), $matchdays);
    }
}
