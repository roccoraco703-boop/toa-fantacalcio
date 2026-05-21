<?php

namespace Modules\Lineups\Models;

use CodeIgniter\Model;

class LineupModel extends Model
{
    protected $table = 'lineups';

    protected $allowedFields = [
        'matchday_id',
        'fantasy_team_id',
        'status',
    ];

    protected $useTimestamps = true;
}
