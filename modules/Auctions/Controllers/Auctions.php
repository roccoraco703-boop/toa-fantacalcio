<?php

namespace Modules\Auctions\Controllers;

use App\Controllers\BaseController;
use Modules\Auctions\Models\AuctionModel;
use Modules\Auctions\Services\AuctionEngineService;

class Auctions extends BaseController
{
    protected $auctionModel;
    protected $engine;

    public function __construct()
    {
        $this->auctionModel = new AuctionModel();
        $this->engine       = new AuctionEngineService();
    }

    public function index()
    {
        return view('Modules\Auctions\Views\index', [
            'title'    => 'Aste',
            'auctions' => $this->auctionModel->findAll(),
        ]);
    }

    public function live(int $auctionId)
    {
        $auction = $this->auctionModel->find($auctionId);
        if (!$auction) {
            return redirect()->to('admin/auctions')->with('error', 'Asta non trovata');
        }

        return view('Modules\Auctions\Views\live', [
            'title'   => 'Asta Live',
            'auction' => $auction,
        ]);
    }

    public function start(int $auctionId)
    {
        try {
            $this->engine->startAuction($auctionId);
            return redirect()->back()->with('success', 'Asta avviata');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function pause(int $auctionId)
    {
        try {
            $this->engine->pauseAuction($auctionId);
            return redirect()->back()->with('success', 'Asta in pausa');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function resume(int $auctionId)
    {
        try {
            $this->engine->resumeAuction($auctionId);
            return redirect()->back()->with('success', 'Asta ripresa');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function skip(int $auctionId)
    {
        try {
            $this->engine->nextPlayer($auctionId);
            return redirect()->back()->with('success', 'Giocatore saltato');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function forceAssign(int $auctionId)
    {
        $teamId   = (int) $this->request->getPost('team_id');
        $playerId = (int) $this->request->getPost('player_id');
        $price    = (float) $this->request->getPost('price');

        try {
            $this->engine->assignPlayer($auctionId, $playerId, $teamId, $price);
            return redirect()->back()->with('success', 'Giocatore assegnato');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
