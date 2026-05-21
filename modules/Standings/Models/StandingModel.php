<?php

namespace Modules\Standings\Models;

use CodeIgniter\Model;

class StandingModel extends Model
{
    protected $table = 'standings';

    protected $allowedFields = [
        'league_id',
        'fantasy_team_id',
        'played',
        'wins',
        'draws',
        'losses',
        'goals_for',
        'goals_against',
        'points',
    ];

    protected $useTimestamps = true;
}
