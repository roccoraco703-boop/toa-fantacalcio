<?php

namespace Modules\Realtime\Events;

use CodeIgniter\Events\Events;
use Modules\Realtime\Services\RealtimeBroadcastService;
use Modules\Realtime\Services\NotificationService;
use Modules\Realtime\Services\ActivityFeedService;

class RealtimeEventListener
{
    protected static $broadcast;
    protected static $notification;
    protected static $activity;

    protected static function init(): void
    {
        if (!isset(self::$broadcast)) {
            self::$broadcast    = new RealtimeBroadcastService();
            self::$notification = new NotificationService();
            self::$activity     = new ActivityFeedService();
        }
    }

    public static function register(): void
    {
        Events::on('matchday_completed', function ($matchday) {
            self::init();
            self::$activity->match((int) $matchday['id'], "Giornata {$matchday['number']} completata");
            self::$broadcast->standingsUpdated((int) $matchday['league_id'], ['matchday_id' => $matchday['id']]);
        });

        Events::on('fixture_completed', function ($fixture) {
            self::init();
            self::$broadcast->matchUpdated((int) $fixture['fixture_id'], $fixture);
        });

        Events::on('auction_started', function ($data) {
            self::init();
            self::$activity->auction((int) $data['auction_id'], 'Asta avviata');
        });

        Events::on('new_bid', function ($data) {
            self::init();
            self::$broadcast->newBid((int) $data['auction_id'], $data);
        });

        Events::on('player_sold', function ($data) {
            self::init();
            self::$broadcast->playerSold((int) $data['auction_id'], $data);
            self::$activity->auction((int) $data['auction_id'], "Giocatore {$data['player_id']} venduto");
        });

        Events::on('notification_created', function ($data) {
            self::init();
            // Evento già broadcastato dal NotificationService
        });

        Events::on('standings_updated', function ($data) {
            self::init();
            // Broadcast gestito da LiveStandingService
        });
    }
}
