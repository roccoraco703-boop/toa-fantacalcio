<?php

namespace Modules\Realtime\Jobs;

use CodeIgniter\Queue\BaseJob;

class CleanupCacheJob extends BaseJob
{
    public function process()
    {
        $prefix = $this->data['prefix'] ?? 'league_';
        $ttl    = $this->data['ttl'] ?? 3600;

        // CodeIgniter non espone una API diretta per pulire per prefix.
        // In produzione usare Redis KEYS + DEL o lasciare l'eviction automatica.
    }
}
