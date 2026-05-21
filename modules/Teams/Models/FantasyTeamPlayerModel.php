<?php

namespace Modules\Teams\Models;

use CodeIgniter\Model;

class FantasyTeamPlayerModel extends Model
{
    protected $table = 'fantasy_team_players';

    protected $allowedFields = [
        'fantasy_team_id',
        'player_id',
        'purchase_price',
    ];

    protected $useTimestamps = true;
}
