<?php

namespace Modules\Core\Services;

use Modules\Matchdays\Models\FixtureModel;
use Modules\Standings\Models\StandingModel;

class StandingService
{
    /**
     * Calcola la classifica di una lega dai risultati delle partite.
     */
    public static function calculate(int $leagueId): array
    {
        $cacheKey = 'league_table_' . $leagueId;

        $fixtureModel  = new FixtureModel();
        $standingModel = new StandingModel();

        // Trova tutte le partite completate della lega
        $fixtures = $fixtureModel
            ->where('status', 'completed')
            ->findAll();

        // Resetta la classifica
        $standingModel->where('league_id', $leagueId)->delete();

        $standings = [];

        foreach ($fixtures as $fixture) {
            $homeId = $fixture['home_team_id'];
            $awayId = $fixture['away_team_id'];

            if (!isset($standings[$homeId])) {
                $standings[$homeId] = self::initStanding($leagueId, $homeId);
            }
            if (!isset($standings[$awayId])) {
                $standings[$awayId] = self::initStanding($leagueId, $awayId);
            }

            $homeScore = (int) $fixture['home_score'];
            $awayScore = (int) $fixture['away_score'];

            $standings[$homeId]['played']++;
            $standings[$awayId]['played']++;
            $standings[$homeId]['goals_for']     += $homeScore;
            $standings[$homeId]['goals_against']  += $awayScore;
            $standings[$awayId]['goals_for']     += $awayScore;
            $standings[$awayId]['goals_against']  += $homeScore;

            if ($homeScore > $awayScore) {
                $standings[$homeId]['wins']++;
                $standings[$homeId]['points'] += 3;
                $standings[$awayId]['losses']++;
            } elseif ($homeScore < $awayScore) {
                $standings[$awayId]['wins']++;
                $standings[$awayId]['points'] += 3;
                $standings[$homeId]['losses']++;
            } else {
                $standings[$homeId]['draws']++;
                $standings[$awayId]['draws']++;
                $standings[$homeId]['points']++;
                $standings[$awayId]['points']++;
            }
        }

        // Salva la classifica
        foreach ($standings as $standing) {
            $existing = $standingModel
                ->where('league_id', $standing['league_id'])
                ->where('fantasy_team_id', $standing['fantasy_team_id'])
                ->first();

            if ($existing) {
                $standingModel->update($existing['id'], $standing);
            } else {
                $standingModel->insert($standing);
            }
        }

        $result = self::getByLeague($leagueId);
        cache()->save($cacheKey, $result, 300);

        return $result;
    }

    /**
     * Inizializza un record classifica.
     */
    protected static function initStanding(int $leagueId, int $teamId): array
    {
        return [
            'league_id'       => $leagueId,
            'fantasy_team_id' => $teamId,
            'played'          => 0,
            'wins'            => 0,
            'draws'           => 0,
            'losses'          => 0,
            'goals_for'       => 0,
            'goals_against'   => 0,
            'points'          => 0,
        ];
    }

    /**
     * Restituisce la classifica ordinata di una lega.
     */
    public static function getByLeague(int $leagueId): array
    {
        $cacheKey = 'league_table_' . $leagueId;
        $cached   = cache()->get($cacheKey);

        if ($cached !== null) {
            return $cached;
        }

        $model = new StandingModel();

        $result = $model
            ->where('league_id', $leagueId)
            ->orderBy('points', 'DESC')
            ->orderBy('goals_for - goals_against', 'DESC')
            ->findAll();

        cache()->save($cacheKey, $result, 300);

        return $result;
    }
}
