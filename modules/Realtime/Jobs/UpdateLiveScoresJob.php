<?php

namespace Modules\Realtime\Jobs;

use CodeIgniter\Queue\BaseJob;
use Modules\Realtime\Services\LiveScoreService;

class UpdateLiveScoresJob extends BaseJob
{
    public function process()
    {
        $fixtureId = $this->data['fixture_id'] ?? 0;
        if (!$fixtureId) {
            throw new \RuntimeException('fixture_id mancante');
        }

        $service = new LiveScoreService();
        $service->calculate((int) $fixtureId);
    }
}
