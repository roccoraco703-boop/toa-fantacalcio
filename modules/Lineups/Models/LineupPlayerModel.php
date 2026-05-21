<?php

namespace Modules\Lineups\Models;

use CodeIgniter\Model;

class LineupPlayerModel extends Model
{
    protected $table = 'lineup_players';

    protected $allowedFields = [
        'lineup_id',
        'player_id',
        'position',
        'starter',
        'is_captain',
        'is_vice_captain',
    ];

    protected $useTimestamps = false;
}
