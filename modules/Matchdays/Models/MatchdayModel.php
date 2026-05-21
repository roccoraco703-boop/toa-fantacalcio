<?php

namespace Modules\Matchdays\Models;

use CodeIgniter\Model;

class MatchdayModel extends Model
{
    protected $table = 'matchdays';

    protected $allowedFields = [
        'league_id',
        'number',
        'slug',
        'status',
        'starts_at',
        'ends_at',
    ];

    protected $useTimestamps = true;
}
