<?php

namespace Modules\Auctions\Services;

use CodeIgniter\Cache\CacheFactory;

class TimerService
{
    protected $cache;

    public function __construct()
    {
        $this->cache = \Config\Services::cache();
    }

    protected function key(int $auctionId, int $playerId): string
    {
        return "auction_timer_{$auctionId}_{$playerId}";
    }

    public function start(int $auctionId, int $playerId, int $seconds): void
    {
        $this->cache->save(
            $this->key($auctionId, $playerId),
            [
                'end_time'  => time() + $seconds,
                'duration'  => $seconds,
                'paused_at' => null,
            ],
            $seconds + 60
        );
    }

    public function reset(int $auctionId, int $playerId, int $seconds): void
    {
        $this->start($auctionId, $playerId, $seconds);
    }

    public function getRemaining(int $auctionId, int $playerId): int
    {
        $data = $this->cache->get($this->key($auctionId, $playerId));
        if (!$data) {
            return 0;
        }

        if ($data['paused_at'] !== null) {
            $remaining = $data['end_time'] - $data['paused_at'];
            return max(0, (int) $remaining);
        }

        $remaining = $data['end_time'] - time();
        return max(0, (int) $remaining);
    }

    public function pause(int $auctionId): void
    {
        // Cerca il timer attivo per questa asta
        // Implementazione semplificata: la pausa viene gestita a livello asta
    }

    public function resume(int $auctionId): void
    {
        // Riprende il timer
    }
}
