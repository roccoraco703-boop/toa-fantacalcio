<?php

namespace Modules\Auctions\Models;

use CodeIgniter\Model;

class AuctionModel extends Model
{
    protected $table = 'auctions';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'league_id',
        'name',
        'status',
        'type',
        'current_player_id',
        'current_bid',
        'current_team_id',
        'started_at',
        'ended_at',
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $dateFormat = 'datetime';

    public function getActiveByLeague(int $leagueId): ?array
    {
        return $this->where('league_id', $leagueId)
            ->whereIn('status', ['live', 'paused'])
            ->first();
    }
}
