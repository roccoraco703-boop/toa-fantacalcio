<?php

namespace App\Jobs;

use CodeIgniter\Queue\BaseJob;
use Modules\Core\Services\StandingService;

class RefreshCache extends BaseJob
{
    public function process()
    {
        $leagueId = $this->data['league_id'] ?? 0;
        if (!$leagueId) {
            throw new \RuntimeException('league_id mancante');
        }

        $keys = [
            'league_table_' . $leagueId,
            'league_fixtures_' . $leagueId,
            'matchday_results_' . $leagueId,
        ];

        foreach ($keys as $key) {
            cache()->delete($key);
        }

        StandingService::getByLeague($leagueId);
    }
}
