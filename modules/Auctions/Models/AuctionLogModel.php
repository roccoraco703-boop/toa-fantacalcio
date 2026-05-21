<?php

namespace Modules\Auctions\Models;

use CodeIgniter\Model;

class AuctionLogModel extends Model
{
    protected $table = 'auction_logs';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'auction_id',
        'type',
        'payload',
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';

    public function getByAuction(int $auctionId, int $limit = 100): array
    {
        return $this->where('auction_id', $auctionId)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}
