<?php

namespace Modules\Realtime\Services;

use Modules\Realtime\Models\ActivityLogModel;

class ActivityFeedService
{
    protected $model;

    public function __construct()
    {
        $this->model = new ActivityLogModel();
    }

    public function log(string $type, string $message, ?int $userId = null, array $payload = []): void
    {
        $this->model->insert([
            'user_id' => $userId,
            'type'    => $type,
            'message' => $message,
            'payload' => json_encode($payload),
        ]);
    }

    public function goal(int $fixtureId, string $playerName): void
    {
        $this->log('goal', "Gol di {$playerName}", null, ['fixture_id' => $fixtureId, 'player' => $playerName]);
    }

    public function transfer(int $fromTeam, int $toTeam, string $playerName): void
    {
        $this->log('transfer', "Trasferimento: {$playerName}", null, ['from' => $fromTeam, 'to' => $toTeam]);
    }

    public function auction(int $auctionId, string $message): void
    {
        $this->log('auction', $message, null, ['auction_id' => $auctionId]);
    }

    public function trade(int $tradeId, string $message): void
    {
        $this->log('trade', $message, null, ['trade_id' => $tradeId]);
    }

    public function match(int $matchdayId, string $message): void
    {
        $this->log('match', $message, null, ['matchday_id' => $matchdayId]);
    }

    public function system(string $message): void
    {
        $this->log('system', $message);
    }

    public function getRecent(int $limit = 50): array
    {
        return $this->model->getRecent($limit);
    }
}
