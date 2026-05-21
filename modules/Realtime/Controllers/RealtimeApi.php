<?php

namespace Modules\Realtime\Controllers;

use CodeIgniter\RESTful\ResourceController;
use Modules\Realtime\Services\ChatService;
use Modules\Realtime\Services\OnlineUserService;
use Modules\Realtime\Services\ActivityFeedService;
use Modules\Realtime\Services\NotificationService;
use Modules\Realtime\Services\RateLimitService;
use Modules\Realtime\Services\LiveStandingService;
use Modules\Realtime\Models\NotificationModel;
use Modules\Realtime\Models\UserSessionModel;

class RealtimeApi extends ResourceController
{
    protected $chat;
    protected $online;
    protected $activity;
    protected $notification;
    protected $rateLimit;
    protected $standing;

    public function __construct()
    {
        $this->chat         = new ChatService();
        $this->online       = new OnlineUserService();
        $this->activity     = new ActivityFeedService();
        $this->notification = new NotificationService();
        $this->rateLimit    = new RateLimitService();
        $this->standing     = new LiveStandingService();
    }

    public function live()
    {
        return $this->respond(['status' => 'ok', 'time' => time()]);
    }

    public function chat(int $leagueId)
    {
        if ($this->request->getMethod() === 'post') {
            try {
                $userId = (int) $this->request->getPost('user_id');
                $message = $this->request->getPost('message');

                $ip = $this->request->getIPAddress();
                $this->rateLimit->allow("chat_{$ip}", 'chat', 20, 60);

                $result = $this->chat->send($leagueId, $userId, $message);
                return $this->respond(['success' => true, 'data' => $result]);
            } catch (\Exception $e) {
                return $this->fail($e->getMessage(), 429);
            }
        }

        $messages = $this->chat->getMessages($leagueId, 100);
        return $this->respond(['messages' => $messages]);
    }

    public function onlineUsers()
    {
        $users = $this->online->getOnline(5);
        return $this->respond(['online' => $users]);
    }

    public function activity()
    {
        $limit = (int) ($this->request->getGet('limit') ?? 50);
        $logs = $this->activity->getRecent($limit);
        return $this->respond(['activity' => $logs]);
    }

    public function notifications(int $userId)
    {
        if ($this->request->getMethod() === 'post') {
            $notificationId = (int) $this->request->getPost('notification_id');
            $this->notification->markRead($notificationId);
            return $this->respond(['success' => true]);
        }

        $unread = $this->notification->getUnread($userId);
        return $this->respond(['notifications' => $unread]);
    }

    public function standings(int $leagueId)
    {
        $table = $this->standing->get($leagueId);
        return $this->respond(['standings' => $table]);
    }

    public function ping()
    {
        $userId = (int) $this->request->getPost('user_id');
        $channel = $this->request->getPost('channel') ?? '';

        if ($userId) {
            $this->online->ping($userId, $channel);
        }

        return $this->respond(['status' => 'pong']);
    }
}
