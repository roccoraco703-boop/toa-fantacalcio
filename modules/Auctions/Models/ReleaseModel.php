<?php

namespace Modules\Auctions\Models;

use CodeIgniter\Model;

class ReleaseModel extends Model
{
    protected $table = 'releases';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'fantasy_team_id',
        'player_id',
        'refund_amount',
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
}
