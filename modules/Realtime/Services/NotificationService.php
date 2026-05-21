<?php

namespace Modules\Realtime\Services;

use Modules\Realtime\Models\NotificationModel;
use CodeIgniter\Events\Events;

class NotificationService
{
    protected $model;
    protected $broadcast;

    public function __construct()
    {
        $this->model     = new NotificationModel();
        $this->broadcast = new RealtimeBroadcastService();
    }

    public function create(int $userId, string $type, string $title, string $message = '', array $payload = []): int
    {
        $id = $this->model->insert([
            'user_id' => $userId,
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
            'payload' => json_encode($payload),
        ]);

        $this->broadcast->notification($userId, [
            'notification_id' => $id,
            'type'            => $type,
            'title'           => $title,
            'message'         => $message,
        ]);

        Events::trigger('notification_created', ['id' => $id, 'user_id' => $userId]);

        return (int) $id;
    }

    public function notifyLeague(int $leagueId, string $type, string $title, string $message = ''): void
    {
        // Notifica tutti i membri della lega (da implementare con query sui team)
        // Stub: qui si potrebbe usare un servizio per ottenere gli user_id della lega
    }

    public function markRead(int $notificationId): void
    {
        $this->model->markAsRead($notificationId);
    }

    public function getUnread(int $userId): array
    {
        return $this->model->getUnread($userId);
    }
}
