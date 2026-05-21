<?php

namespace Engine\Services;

use Engine\Models\FixtureLiveDataModel;
use CodeIgniter\Events\Events;

class FixtureLiveDataService
{
    protected $model;

    public function __construct()
    {
        $this->model = new FixtureLiveDataModel();
    }

    /**
     * Avvia una partita (status → live, minuto 0).
     */
    public function startMatch(int $fixtureId): array
    {
        $this->model->updateLive($fixtureId, [
            'status'          => 'live',
            'minute'          => 0,
            'home_live_score' => 0,
            'away_live_score' => 0,
        ]);

        Events::trigger('fixture_live_started', ['fixture_id' => $fixtureId]);

        return $this->model->getByFixture($fixtureId);
    }

    /**
     * Aggiorna il minuto della partita.
     */
    public function updateMinute(int $fixtureId, int $minute): array
    {
        $this->model->updateLive($fixtureId, ['minute' => $minute]);

        return $this->model->getByFixture($fixtureId);
    }

    /**
     * Aggiorna il punteggio live.
     */
    public function updateScore(int $fixtureId, int $homeScore, int $awayScore): array
    {
        $this->model->updateLive($fixtureId, [
            'home_live_score' => $homeScore,
            'away_live_score' => $awayScore,
        ]);

        return $this->model->getByFixture($fixtureId);
    }

    /**
     * Incrementa gol casa.
     */
    public function goalHome(int $fixtureId): array
    {
        $live = $this->model->getByFixture($fixtureId);
        $live['home_live_score']++;
        $this->model->updateLive($fixtureId, ['home_live_score' => $live['home_live_score']]);

        return $this->model->getByFixture($fixtureId);
    }

    /**
     * Incrementa gol trasferta.
     */
    public function goalAway(int $fixtureId): array
    {
        $live = $this->model->getByFixture($fixtureId);
        $live['away_live_score']++;
        $this->model->updateLive($fixtureId, ['away_live_score' => $live['away_live_score']]);

        return $this->model->getByFixture($fixtureId);
    }

    /**
     * Termina una partita (status → completed).
     */
    public function endMatch(int $fixtureId): array
    {
        $this->model->updateLive($fixtureId, ['status' => 'completed']);

        Events::trigger('fixture_live_ended', ['fixture_id' => $fixtureId]);

        return $this->model->getByFixture($fixtureId);
    }

    /**
     * Recupera dati live di una partita.
     */
    public function get(int $fixtureId): array
    {
        return $this->model->getByFixture($fixtureId);
    }

    /**
     * Recupera tutte le partite live.
     */
    public function getAllLive(): array
    {
        return $this->model->getAllLive();
    }
}
