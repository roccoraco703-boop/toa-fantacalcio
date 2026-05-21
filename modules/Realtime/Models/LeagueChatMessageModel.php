<?php

namespace Modules\Realtime\Models;

use CodeIgniter\Model;

class LeagueChatMessageModel extends Model
{
    protected $table = 'league_chat_messages';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'league_id',
        'user_id',
        'message',
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';

    public function getByLeague(int $leagueId, int $limit = 100): array
    {
        return $this->where('league_id', $leagueId)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}
