<?php

namespace Modules\Realtime\Jobs;

use CodeIgniter\Queue\BaseJob;
use Modules\Realtime\Services\NotificationService;

class SendNotificationJob extends BaseJob
{
    public function process()
    {
        $userId  = $this->data['user_id'] ?? 0;
        $type    = $this->data['type'] ?? 'system';
        $title   = $this->data['title'] ?? '';
        $message = $this->data['message'] ?? '';
        $payload = $this->data['payload'] ?? [];

        if (!$userId || !$title) {
            throw new \RuntimeException('user_id o title mancante');
        }

        $service = new NotificationService();
        $service->create((int) $userId, $type, $title, $message, $payload);
    }
}
