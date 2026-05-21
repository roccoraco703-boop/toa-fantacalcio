<?php

namespace Modules\Auctions\Models;

use CodeIgniter\Model;

class AuctionPlayerModel extends Model
{
    protected $table = 'auction_players';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'auction_id',
        'player_id',
        'status',
        'sold_to_team_id',
        'sold_price',
        'sort_order',
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getWaitingPlayers(int $auctionId): array
    {
        return $this->where('auction_id', $auctionId)
            ->where('status', 'waiting')
            ->orderBy('sort_order', 'ASC')
            ->findAll();
    }

    public function getActivePlayer(int $auctionId): ?array
    {
        return $this->where('auction_id', $auctionId)
            ->where('status', 'active')
            ->first();
    }

    public function getSoldPlayers(int $auctionId): array
    {
        return $this->where('auction_id', $auctionId)
            ->where('status', 'sold')
            ->findAll();
    }
}
