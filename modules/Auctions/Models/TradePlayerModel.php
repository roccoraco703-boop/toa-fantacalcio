<?php

namespace Modules\Auctions\Models;

use CodeIgniter\Model;

class TradePlayerModel extends Model
{
    protected $table = 'trade_players';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'trade_id',
        'player_id',
        'direction',
    ];
}
