<?php

namespace Engine\Models;

use CodeIgniter\Model;

class FixtureLiveDataModel extends Model
{
    protected $table      = 'fixture_live_data';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'fixture_id',
        'home_live_score',
        'away_live_score',
        'minute',
        'status',
    ];
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    /**
     * Recupera i dati live di una partita (crea se non esistono).
     */
    public function getByFixture(int $fixtureId): array
    {
        $row = $this->where('fixture_id', $fixtureId)->first();

        if (!$row) {
            $this->insert([
                'fixture_id'      => $fixtureId,
                'home_live_score' => 0,
                'away_live_score' => 0,
                'minute'          => 0,
                'status'          => 'pending',
                'updated_at'      => date('Y-m-d H:i:s'),
            ]);
            $row = $this->where('fixture_id', $fixtureId)->first();
        }

        return $row;
    }

    /**
     * Recupera tutte le partite attualmente live.
     */
    public function getAllLive(): array
    {
        return $this
            ->where('status', 'live')
            ->orderBy('updated_at', 'DESC')
            ->findAll();
    }

    /**
     * Aggiorna dati live di una partita.
     */
    public function updateLive(int $fixtureId, array $data): bool
    {
        $data['updated_at'] = date('Y-m-d H:i:s');

        $existing = $this->where('fixture_id', $fixtureId)->first();

        if ($existing) {
            return $this->update($existing['id'], $data);
        }

        $data['fixture_id'] = $fixtureId;
        return (bool) $this->insert($data);
    }
}
