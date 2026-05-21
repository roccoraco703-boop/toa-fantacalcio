<?php

namespace Modules\Leagues\Models;

use CodeIgniter\Model;

class LeagueModel extends Model
{
    protected $table = 'leagues';

    protected $allowedFields = [
        'name',
        'slug',
        'season',
        'max_teams',
        'budget',
        'status',
        'created_by'
    ];

    protected $useTimestamps = true;
}
