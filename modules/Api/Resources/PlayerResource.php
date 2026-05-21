<?php

namespace Modules\Api\Resources;

class PlayerResource
{
    public static function toArray(array $player): array
    {
        return [
            'id'           => (int) $player['id'],
            'name'         => $player['name'],
            'surname'      => $player['surname'] ?? null,
            'role'         => $player['role'] ?? null,
            'team'         => $player['team'] ?? null,
            'quotation'    => (float) ($player['quotation'] ?? 0),
            'photo'        => $player['photo'] ?? null,
            'created_at'   => $player['created_at'] ?? null,
        ];
    }

    public static function collection(array $players): array
    {
        return array_map(fn ($p) => self::toArray($p), $players);
    }
}
