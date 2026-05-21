<?php

namespace Modules\Matchdays\Models;

use CodeIgniter\Model;

class FixtureModel extends Model
{
    protected $table = 'fixtures';

    protected $allowedFields = [
        'matchday_id',
        'home_team_id',
        'away_team_id',
        'home_score',
        'away_score',
        'home_points',
        'away_points',
        'status',
        'processed',
    ];

    protected $useTimestamps = true;
}
