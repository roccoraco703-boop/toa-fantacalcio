<?php

namespace Modules\Realtime\Models;

use CodeIgniter\Model;

class UserSessionModel extends Model
{
    protected $table = 'user_sessions';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'last_activity',
        'channel',
        'ip_address',
        'status',
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getOnlineUsers(int $minutes = 5): array
    {
        $threshold = date('Y-m-d H:i:s', strtotime("-{$minutes} minutes"));
        return $this->where('last_activity >=', $threshold)
            ->where('status', 'online')
            ->findAll();
    }

    public function touch(int $userId, string $channel = ''): void
    {
        $existing = $this->where('user_id', $userId)->first();
        $data = [
            'last_activity' => date('Y-m-d H:i:s'),
            'status'        => 'online',
        ];
        if ($channel) {
            $data['channel'] = $channel;
        }
        if ($existing) {
            $this->update($existing['id'], $data);
        } else {
            $data['user_id'] = $userId;
            $this->insert($data);
        }
    }
}
