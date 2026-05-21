<?php

namespace Engine\Models;

use CodeIgniter\Model;

class FixtureEventModel extends Model
{
    protected $table      = 'fixture_events';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'fixture_id',
        'minute',
        'event_type',
        'player_id',
        'description',
    ];
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $dateFormat   = 'datetime';

    /**
     * Recupera tutti gli eventi di una partita ordinati per minuto.
     */
    public function getByFixture(int $fixtureId): array
    {
        return $this
            ->where('fixture_id', $fixtureId)
            ->orderBy('minute', 'ASC')
            ->orderBy('created_at', 'ASC')
            ->findAll();
    }

    /**
     * Recupera eventi per tipo.
     */
    public function getByType(int $fixtureId, string $eventType): array
    {
        return $this
            ->where('fixture_id', $fixtureId)
            ->where('event_type', $eventType)
            ->orderBy('minute', 'ASC')
            ->findAll();
    }

    /**
     * Conta gli eventi per tipo in una partita.
     */
    public function countByType(int $fixtureId, string $eventType): int
    {
        return $this
            ->where('fixture_id', $fixtureId)
            ->where('event_type', $eventType)
            ->countAllResults();
    }
}
