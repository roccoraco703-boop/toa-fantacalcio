<?php

namespace Modules\Api\Models;

use CodeIgniter\Model;

class WebhookEventModel extends Model
{
    protected $table = 'webhook_events';
    protected $primaryKey = 'id';
    protected $allowedFields = ['event', 'payload', 'status'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getPending(int $limit = 100): array
    {
        return $this->where('status', 'pending')
            ->orderBy('created_at', 'ASC')
            ->limit($limit)
            ->findAll();
    }
}
