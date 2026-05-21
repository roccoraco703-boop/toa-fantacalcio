<?php

namespace Modules\Realtime\Services;

use Modules\Realtime\Models\UserSessionModel;

class OnlineUserService
{
    protected $sessionModel;

    public function __construct()
    {
        $this->sessionModel = new UserSessionModel();
    }

    public function ping(int $userId, string $channel = ''): void
    {
        $this->sessionModel->touch($userId, $channel);
    }

    public function getOnline(int $minutes = 5): array
    {
        return $this->sessionModel->getOnlineUsers($minutes);
    }

    public function setAway(int $userId): void
    {
        $existing = $this->sessionModel->where('user_id', $userId)->first();
        if ($existing) {
            $this->sessionModel->update($existing['id'], ['status' => 'away']);
        }
    }

    public function setOffline(int $userId): void
    {
        $existing = $this->sessionModel->where('user_id', $userId)->first();
        if ($existing) {
            $this->sessionModel->update($existing['id'], ['status' => 'offline']);
        }
    }
}
