<?php

namespace Modules\Realtime\Services;

use CodeIgniter\Events\Events;
use Predis\Client;

class RealtimeBroadcastService
{
    protected ?Client $redis = null;

    public function __construct()
    {
        try {
            $config = \Config\Services::cache()->getConfig()['redis'] ?? [
                'scheme'   => 'tcp',
                'host'     => '127.0.0.1',
                'port'     => 6379,
                'database' => 0,
            ];
            $this->redis = new Client($config);
        } catch (\Exception $e) {
            // Redis non disponibile: fallback su eventi CI4
        }
    }

    /**
     * Pubblica un evento su un canale.
     */
    public function broadcast(string $channel, string $event, array $payload): void
    {
        $data = json_encode([
            'event'   => $event,
            'payload' => $payload,
            'time'    => time(),
        ]);

        if ($this->redis) {
            $this->redis->publish("channel:{$channel}", $data);
        }

        Events::trigger('realtime_broadcast', [
            'channel' => $channel,
            'event'   => $event,
            'data'    => $payload,
        ]);
    }

    /**
     * Alias per eventi comuni.
     */
    public function matchUpdated(int $fixtureId, array $data): void
    {
        $this->broadcast("match.{$fixtureId}", 'match_updated', $data);
    }

    public function standingsUpdated(int $leagueId, array $data): void
    {
        $this->broadcast("league.{$leagueId}", 'standings_updated', $data);
    }

    public function auctionEvent(int $auctionId, string $event, array $data): void
    {
        $this->broadcast("auction.{$auctionId}", $event, $data);
    }

    public function newBid(int $auctionId, array $data): void
    {
        $this->broadcast("auction.{$auctionId}", 'new_bid', $data);
    }

    public function playerSold(int $auctionId, array $data): void
    {
        $this->broadcast("auction.{$auctionId}", 'player_sold', $data);
    }

    public function goalScored(int $fixtureId, array $data): void
    {
        $this->broadcast("match.{$fixtureId}", 'goal_scored', $data);
    }

    public function lineupSubmitted(int $matchdayId, array $data): void
    {
        $this->broadcast("matchday.{$matchdayId}", 'lineup_submitted', $data);
    }

    public function chatMessage(int $leagueId, array $data): void
    {
        $this->broadcast("league.{$leagueId}", 'chat_message', $data);
    }

    public function notification(int $userId, array $data): void
    {
        $this->broadcast("user.{$userId}", 'notification', $data);
    }
}
