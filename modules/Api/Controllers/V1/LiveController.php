<?php

namespace Modules\Api\Controllers\V1;

use Modules\Api\Controllers\BaseApiController;
use Modules\Realtime\Services\LiveStandingService;
use Modules\Realtime\Models\RealtimeScoreModel;
use Modules\Auctions\Models\AuctionModel;

class LiveController extends BaseApiController
{
    public function scores()
    {
        $scoreModel = new RealtimeScoreModel();
        $scores = $scoreModel->findAll();
        return $this->success($scores);
    }

    public function standings(int $leagueId)
    {
        $service = new LiveStandingService();
        return $this->success(['standings' => $service->get($leagueId)]);
    }

    public function auction(int $auctionId)
    {
        $auctionModel = new AuctionModel();
        $auction = $auctionModel->find($auctionId);
        if (!$auction) {
            return $this->error('Auction not found', [], 404);
        }

        return $this->success($auction);
    }
}
