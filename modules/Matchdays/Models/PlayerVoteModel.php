<?php

namespace Modules\Matchdays\Models;

use CodeIgniter\Model;

class PlayerVoteModel extends Model
{
    protected $table = 'player_votes';

    protected $allowedFields = [
        'matchday_id',
        'player_id',
        'vote',
        'goals',
        'assists',
        'yellow_cards',
        'red_cards',
        'clean_sheet',
        'bonus',
        'malus',
        'final_score',
    ];

    protected $useTimestamps = true;
}
