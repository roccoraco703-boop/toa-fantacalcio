<?php

namespace App\Jobs;

use CodeIgniter\Queue\BaseJob;
use Engine\Services\MatchEngineService;
use Modules\Matchdays\Models\FixtureModel;
use Modules\Matchdays\Models\MatchdayModel;

class ProcessMatchdayFixtures extends BaseJob
{
    public function process()
    {
        $matchdayId = $this->data['matchday_id'] ?? 0;
        if (!$matchdayId) {
            throw new \RuntimeException('matchday_id mancante');
        }

        $matchday = (new MatchdayModel())->find($matchdayId);
        if (!$matchday) {
            throw new \RuntimeException('Giornata non trovata');
        }

        $fixtureModel = new FixtureModel();
        $fixtures = $fixtureModel
            ->where('matchday_id', $matchdayId)
            ->where('status !=', 'completed')
            ->findAll();

        $engine = new MatchEngineService();

        foreach ($fixtures as $fixture) {
            $engine->processMatch((int) $fixture['id'], false);
        }
    }
}
