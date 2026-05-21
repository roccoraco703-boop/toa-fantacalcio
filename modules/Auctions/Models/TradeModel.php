<?php

namespace Modules\Auctions\Models;

use CodeIgniter\Model;

class TradeModel extends Model
{
    protected $table = 'trades';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'league_id',
        'from_team_id',
        'to_team_id',
        'status',
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getPendingByLeague(int $leagueId): array
    {
        return $this->where('league_id', $leagueId)
            ->where('status', 'pending')
            ->findAll();
    }
}
