<?php

namespace Modules\Auctions\Models;

use CodeIgniter\Model;

class AuctionBidModel extends Model
{
    protected $table = 'auction_bids';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'auction_id',
        'player_id',
        'fantasy_team_id',
        'bid_amount',
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';

    public function getHighestBid(int $auctionId, int $playerId): ?array
    {
        return $this->where('auction_id', $auctionId)
            ->where('player_id', $playerId)
            ->orderBy('bid_amount', 'DESC')
            ->orderBy('created_at', 'ASC')
            ->first();
    }

    public function getBidHistory(int $auctionId, int $playerId): array
    {
        return $this->where('auction_id', $auctionId)
            ->where('player_id', $playerId)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }
}
