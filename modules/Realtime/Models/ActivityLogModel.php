<?php

namespace Modules\Realtime\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table = 'activity_logs';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'type',
        'message',
        'payload',
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';

    public function getRecent(int $limit = 50): array
    {
        return $this->orderBy('created_at', 'DESC')->limit($limit)->findAll();
    }

    public function getByType(string $type, int $limit = 50): array
    {
        return $this->where('type', $type)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}
