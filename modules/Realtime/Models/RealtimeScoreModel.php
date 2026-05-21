<?php

namespace Modules\Realtime\Models;

use CodeIgniter\Model;

class RealtimeScoreModel extends Model
{
    protected $table = 'realtime_scores';
    protected $primaryKey = 'fixture_id';
    protected $allowedFields = [
        'fixture_id',
        'home_live_points',
        'away_live_points',
        'home_live_goals',
        'away_live_goals',
    ];
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
}
