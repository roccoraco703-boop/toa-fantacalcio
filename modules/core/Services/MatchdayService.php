<?php

namespace Modules\Core\Services;

use CodeIgniter\Events\Events;
use Modules\Matchdays\Models\MatchdayModel;

class MatchdayService
{
    /**
     * Avvia una giornata (cambia stato in live).
     */
    public static function start(int $matchdayId): bool
    {
        $model = new MatchdayModel();

        return (bool) $model->update($matchdayId, [
            'status'    => 'live',
            'starts_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Completa una giornata, triggera gli eventi e avvia il calcolo asincrono.
     */
    public static function complete(int $matchdayId): bool
    {
        $model = new MatchdayModel();

        $result = $model->update($matchdayId, [
            'status'  => 'completed',
            'ends_at' => date('Y-m-d H:i:s'),
        ]);

        if ($result) {
            $matchday = $model->find($matchdayId);
            if ($matchday) {
                Events::trigger('matchday_completed', $matchday);

                // Dispatch asincrono: fixtures -> standings -> cache
                service('queue')->chain(function ($chain) use ($matchday) {
                    $chain
                        ->push('matchdays', 'process-matchday-fixtures', ['matchday_id' => $matchday['id']])
                        ->push('matchdays', 'update-standings', ['league_id' => $matchday['league_id']])
                        ->push('matchdays', 'refresh-cache', ['league_id' => $matchday['league_id']]);
                });
            }
        }

        return (bool) $result;
    }

    /**
     * Genera le giornate per una lega (round-robin semplice).
     */
    public static function generate(int $leagueId, array $teamIds): void
    {
        $model = new MatchdayModel();
        $count = count($teamIds);

        for ($i = 1; $i < $count; $i++) {
            $model->insert([
                'league_id' => $leagueId,
                'number'    => $i,
                'status'    => 'pending',
            ]);
        }
    }
}
