<?php

namespace Modules\Auctions\Controllers;

use CodeIgniter\RESTful\ResourceController;
use Modules\Auctions\Models\AuctionModel;
use Modules\Auctions\Models\AuctionBidModel;
use Modules\Auctions\Models\AuctionPlayerModel;
use Modules\Auctions\Models\AuctionLogModel;
use Modules\Auctions\Services\AuctionEngineService;
use Modules\Auctions\Services\TimerService;

class AuctionApi extends ResourceController
{
    protected $auctionModel;
    protected $auctionBidModel;
    protected $auctionPlayerModel;
    protected $auctionLogModel;
    protected $engine;
    protected $timerService;

    public function __construct()
    {
        $this->auctionModel       = new AuctionModel();
        $this->auctionBidModel    = new AuctionBidModel();
        $this->auctionPlayerModel = new AuctionPlayerModel();
        $this->auctionLogModel    = new AuctionLogModel();
        $this->engine             = new AuctionEngineService();
        $this->timerService       = new TimerService();
    }

    public function live(int $auctionId)
    {
        $auction = $this->auctionModel->find($auctionId);
        if (!$auction) {
            return $this->failNotFound('Asta non trovata');
        }

        $currentPlayer = null;
        $timer = 0;
        if ($auction['current_player_id']) {
            $currentPlayer = $auction['current_player_id'];
            $timer = $this->timerService->getRemaining($auctionId, $auction['current_player_id']);
        }

        $sold = $this->auctionPlayerModel->getSoldPlayers($auctionId);

        return $this->respond([
            'auction'        => $auction,
            'current_player' => $currentPlayer,
            'timer'          => $timer,
            'sold_count'     => count($sold),
        ]);
    }

    public function bid(int $auctionId)
    {
        $teamId = (int) $this->request->getPost('team_id');
        $amount = (float) $this->request->getPost('amount');

        try {
            $result = $this->engine->placeBid($auctionId, $teamId, $amount);
            return $this->respond(['success' => true, 'data' => $result]);
        } catch (\Exception $e) {
            return $this->fail($e->getMessage(), 400);
        }
    }

    public function player(int $auctionId)
    {
        $auction = $this->auctionModel->find($auctionId);
        if (!$auction || !$auction['current_player_id']) {
            return $this->failNotFound('Nessun giocatore attivo');
        }

        $timer = $this->timerService->getRemaining($auctionId, $auction['current_player_id']);
        $history = $this->auctionBidModel->getBidHistory($auctionId, $auction['current_player_id']);

        return $this->respond([
            'player_id' => $auction['current_player_id'],
            'current_bid' => $auction['current_bid'],
            'current_team_id' => $auction['current_team_id'],
            'timer' => $timer,
            'history' => $history,
        ]);
    }

    public function history(int $auctionId)
    {
        $logs = $this->auctionLogModel->getByAuction($auctionId, 200);
        return $this->respond(['logs' => $logs]);
    }

    public function timer(int $auctionId)
    {
        $auction = $this->auctionModel->find($auctionId);
        if (!$auction || !$auction['current_player_id']) {
            return $this->respond(['timer' => 0]);
        }

        $timer = $this->timerService->getRemaining($auctionId, $auction['current_player_id']);

        return $this->respond([
            'timer' => $timer,
            'player_id' => $auction['current_player_id'],
        ]);
    }
}
