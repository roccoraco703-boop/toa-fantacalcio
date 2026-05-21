<?php

namespace Modules\Teams\Models;

use CodeIgniter\Model;

class FantasyTeamModel extends Model
{
    protected $table = 'fantasy_teams';

    protected $allowedFields = [
        'league_id',
        'user_id',
        'name',
        'slug',
        'logo',
        'budget_remaining',
        'points',
    ];

    protected $useTimestamps = true;
}
