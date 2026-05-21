<?php

namespace Modules\Realtime\Jobs;

use CodeIgniter\Queue\BaseJob;
use Modules\Realtime\Services\RealtimeBroadcastService;

class BroadcastEventJob extends BaseJob
{
    public function process()
    {
        $channel = $this->data['channel'] ?? '';
        $event   = $this->data['event'] ?? '';
        $payload = $this->data['payload'] ?? [];

        if (!$channel || !$event) {
            throw new \RuntimeException('channel o event mancante');
        }

        $service = new RealtimeBroadcastService();
        $service->broadcast($channel, $event, $payload);
    }
}
