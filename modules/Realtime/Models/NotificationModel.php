<?php

namespace Modules\Realtime\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table = 'notifications';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'type',
        'title',
        'message',
        'payload',
        'read_at',
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';

    public function getUnread(int $userId): array
    {
        return $this->where('user_id', $userId)
            ->where('read_at', null)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    public function markAsRead(int $notificationId): void
    {
        $this->update($notificationId, ['read_at' => date('Y-m-d H:i:s')]);
    }

    public function markAllRead(int $userId): void
    {
        $this->where('user_id', $userId)
            ->where('read_at', null)
            ->set(['read_at' => date('Y-m-d H:i:s')])
            ->update();
    }
}
