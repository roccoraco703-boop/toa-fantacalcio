<?php

namespace Engine\Services;

use Engine\Models\FixtureEventModel;
use CodeIgniter\Events\Events;

class FixtureEventService
{
    protected $model;

    public function __construct()
    {
        $this->model = new FixtureEventModel();
    }

    /**
     * Registra un evento durante una partita.
     *
     * @param int    $fixtureId
     * @param int    $minute
     * @param string $eventType  goal|assist|yellow|red|substitution|penalty_saved
     * @param int    $playerId
     * @param string $description
     * @return int   ID evento inserito
     */
    public function log(int $fixtureId, int $minute, string $eventType, ?int $playerId = null, ?string $description = null): int
    {
        $data = [
            'fixture_id'  => $fixtureId,
            'minute'      => $minute,
            'event_type'  => $eventType,
            'player_id'   => $playerId,
            'description' => $description,
        ];

        $id = $this->model->insert($data);

        Events::trigger('fixture_event_logged', array_merge($data, ['id' => $id]));

        return (int) $id;
    }

    /**
     * Recupera la cronologia completa di una partita.
     */
    public function timeline(int $fixtureId): array
    {
        return $this->model->getByFixture($fixtureId);
    }

    /**
     * Genera eventi automatici da un array di voti giocatore.
     */
    public function generateFromVotes(int $fixtureId, array $votes): void
    {
        foreach ($votes as $vote) {
            $minute = rand(1, 90);

            if (($vote['goals'] ?? 0) > 0) {
                for ($i = 0; $i < $vote['goals']; $i++) {
                    $this->log($fixtureId, rand(1, 90), 'goal', $vote['player_id'], 'Goal segnato');
                }
            }

            if (($vote['assists'] ?? 0) > 0) {
                for ($i = 0; $i < $vote['assists']; $i++) {
                    $this->log($fixtureId, rand(1, 90), 'assist', $vote['player_id'], 'Assist');
                }
            }

            if (($vote['yellow_cards'] ?? 0) > 0) {
                $this->log($fixtureId, rand(1, 90), 'yellow', $vote['player_id'], 'Cartellino giallo');
            }

            if (($vote['red_cards'] ?? 0) > 0) {
                $this->log($fixtureId, rand(1, 90), 'red', $vote['player_id'], 'Cartellino rosso');
            }

            if (($vote['penalties_saved'] ?? 0) > 0) {
                $this->log($fixtureId, rand(1, 90), 'penalty_saved', $vote['player_id'], 'Rigore parato');
            }
        }
    }

    /**
     * Elimina tutti gli eventi di una partita.
     */
    public function clear(int $fixtureId): void
    {
        $this->model->where('fixture_id', $fixtureId)->delete();
    }
}
