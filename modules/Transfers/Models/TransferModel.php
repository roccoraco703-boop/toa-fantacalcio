<?php

namespace Modules\Transfers\Models;

use CodeIgniter\Model;

class TransferModel extends Model
{
    protected $table = 'transfers';

    protected $allowedFields = [
        'league_id',
        'fantasy_team_id',
        'player_id',
        'type',
        'amount',
    ];

    protected $useTimestamps = true;
}
