<?php

namespace Modules\Realtime\Services;

use Modules\Core\Services\StandingService;

class LiveStandingService
{
    /**
     * Ricalcola e pubblica la classifica live.
     */
    public function update(int $leagueId): array
    {
        $table = StandingService::calculate($leagueId);

        cache()->save("league_standings_{$leagueId}", $table, 60);

        $broadcast = new RealtimeBroadcastService();
        $broadcast->standingsUpdated($leagueId, ['table' => $table]);

        return $table;
    }

    /**
     * Restituisce classifica cached o la ricalcola.
     */
    public function get(int $leagueId): array
    {
        $cached = cache()->get("league_standings_{$leagueId}");
        if ($cached !== null) {
            return $cached;
        }

        return $this->update($leagueId);
    }
}
