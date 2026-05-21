<?php

namespace App\Jobs;

use CodeIgniter\Queue\BaseJob;
use Modules\Core\Services\StandingService;

class UpdateStandings extends BaseJob
{
    public function process()
    {
        $leagueId = $this->data['league_id'] ?? 0;
        if (!$leagueId) {
            throw new \RuntimeException('league_id mancante');
        }

        StandingService::calculate($leagueId);
    }
}
