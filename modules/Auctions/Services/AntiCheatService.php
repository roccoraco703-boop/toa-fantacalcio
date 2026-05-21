<?php

namespace Modules\Auctions\Services;

use CodeIgniter\Cache\CacheFactory;

class AntiCheatService
{
    protected $cache;

    public function __construct()
    {
        $this->cache = \Config\Services::cache();
    }

    public function validateBid(int $auctionId, int $teamId, float $amount): void
    {
        // Rate limit: max 1 offerta al secondo
        $lastKey = "last_bid_{$auctionId}_{$teamId}";
        $lastBid = $this->cache->get($lastKey);

        if ($lastBid && (time() - $lastBid) < 1) {
            throw new \RuntimeException('Troppi rilanci troppo veloci');
        }

        $this->cache->save($lastKey, time(), 5);

        // Offerta impossibile (negativa o zero)
        if ($amount <= 0) {
            throw new \RuntimeException('Offerta non valida');
        }

        // Flood detection: max 10 offerte in 60 secondi
        $floodKey = "bid_flood_{$auctionId}_{$teamId}";
        $floodData = $this->cache->get($floodKey);
        if (!is_array($floodData)) {
            $floodData = [];
        }

        $now = time();
        $floodData = array_filter($floodData, fn ($t) => ($now - $t) < 60);
        $floodData[] = $now;

        if (count($floodData) > 10) {
            throw new \RuntimeException('Flood di offerte rilevato');
        }

        $this->cache->save($floodKey, $floodData, 120);
    }
}
