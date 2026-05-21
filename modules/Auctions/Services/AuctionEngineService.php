<?php

namespace Modules\Auctions\Services;

use CodeIgniter\Events\Events;
use Modules\Auctions\Models\AuctionModel;
use Modules\Auctions\Models\AuctionBidModel;
use Modules\Auctions\Models\AuctionPlayerModel;
use Modules\Auctions\Models\AuctionLogModel;
use Modules\Teams\Models\FantasyTeamModel;
use Modules\Teams\Models\FantasyTeamPlayerModel;

class AuctionEngineService
{
    protected $auctionModel;
    protected $auctionBidModel;
    protected $auctionPlayerModel;
    protected $auctionLogModel;
    protected $teamModel;
    protected $teamPlayerModel;
    protected $timerService;
    protected $creditService;
    protected $antiCheatService;

    public function __construct()
    {
        $this->auctionModel       = new AuctionModel();
        $this->auctionBidModel    = new AuctionBidModel();
        $this->auctionPlayerModel = new AuctionPlayerModel();
        $this->auctionLogModel    = new AuctionLogModel();
        $this->teamModel          = new FantasyTeamModel();
        $this->teamPlayerModel    = new FantasyTeamPlayerModel();
        $this->timerService       = new TimerService();
        $this->creditService      = new CreditService();
        $this->antiCheatService   = new AntiCheatService();
    }

    /**
     * Avvia un'asta.
     */
    public function startAuction(int $auctionId): array
    {
        $auction = $this->auctionModel->find($auctionId);
        if (!$auction || $auction['status'] !== 'pending') {
            throw new \RuntimeException('Asta non disponibile per l\'avvio');
        }

        $this->auctionModel->update($auctionId, [
            'status'     => 'live',
            'started_at' => date('Y-m-d H:i:s'),
        ]);

        $this->logEvent($auctionId, 'auction_started', ['auction_id' => $auctionId]);
        Events::trigger('auction_started', ['auction_id' => $auctionId]);

        return $this->nextPlayer($auctionId);
    }

    /**
     * Passa al prossimo giocatore in coda.
     */
    public function nextPlayer(int $auctionId): array
    {
        $auction = $this->auctionModel->find($auctionId);
        if (!$auction || $auction['status'] !== 'live') {
            throw new \RuntimeException('Asta non attiva');
        }

        // Chiude eventuale giocatore attivo precedente
        $active = $this->auctionPlayerModel->getActivePlayer($auctionId);
        if ($active && $active['status'] === 'active') {
            $this->closePlayerAuction($auctionId, $active['player_id']);
        }

        // Trova prossimo giocatore in attesa
        $waiting = $this->auctionPlayerModel->getWaitingPlayers($auctionId);
        if (empty($waiting)) {
            return $this->finishAuction($auctionId);
        }

        $next = $waiting[0];
        $this->auctionPlayerModel->update($next['id'], [
            'status' => 'active',
        ]);

        $this->auctionModel->update($auctionId, [
            'current_player_id' => $next['player_id'],
            'current_bid'       => 1,
            'current_team_id'   => null,
        ]);

        $this->timerService->start($auctionId, $next['player_id'], 10);

        $this->logEvent($auctionId, 'player_active', [
            'player_id' => $next['player_id'],
        ]);
        Events::trigger('player_active', [
            'auction_id'  => $auctionId,
            'player_id'   => $next['player_id'],
            'timer'       => 10,
        ]);

        return [
            'player_id' => $next['player_id'],
            'timer'     => 10,
        ];
    }

    /**
     * Piazza un'offerta.
     */
    public function placeBid(int $auctionId, int $teamId, float $amount): array
    {
        $auction = $this->auctionModel->find($auctionId);
        if (!$auction || $auction['status'] !== 'live') {
            throw new \RuntimeException('Asta non attiva');
        }

        $playerId = $auction['current_player_id'];
        if (!$playerId) {
            throw new \RuntimeException('Nessun giocatore in asta');
        }

        $this->antiCheatService->validateBid($auctionId, $teamId, $amount);

        $team = $this->teamModel->find($teamId);
        if (!$team) {
            throw new \RuntimeException('Squadra non trovata');
        }

        $currentBid = (float) ($auction['current_bid'] ?? 1);
        if ($amount <= $currentBid) {
            throw new \RuntimeException('Offerta troppo bassa');
        }

        $budget = $this->creditService->getRemainingBudget($teamId);
        if ($amount > $budget) {
            throw new \RuntimeException('Crediti insufficienti');
        }

        $this->auctionBidModel->insert([
            'auction_id'      => $auctionId,
            'player_id'       => $playerId,
            'fantasy_team_id' => $teamId,
            'bid_amount'      => $amount,
        ]);

        $this->auctionModel->update($auctionId, [
            'current_bid'     => $amount,
            'current_team_id' => $teamId,
        ]);

        $this->timerService->reset($auctionId, $playerId, 10);

        $this->logEvent($auctionId, 'bid', [
            'player_id' => $playerId,
            'team_id'   => $teamId,
            'amount'    => $amount,
        ]);
        Events::trigger('new_bid', [
            'auction_id'  => $auctionId,
            'player_id'   => $playerId,
            'team_id'     => $teamId,
            'amount'      => $amount,
            'timer'       => 10,
        ]);

        return [
            'player_id' => $playerId,
            'team_id'   => $teamId,
            'amount'    => $amount,
            'timer'     => 10,
        ];
    }

    /**
     * Chiude l'asta per il giocatore corrente.
     */
    public function closePlayerAuction(int $auctionId, int $playerId): array
    {
        $auction = $this->auctionModel->find($auctionId);
        if (!$auction) {
            throw new \RuntimeException('Asta non trovata');
        }

        $highest = $this->auctionBidModel->getHighestBid($auctionId, $playerId);

        if ($highest) {
            $this->assignPlayer($auctionId, $playerId, (int) $highest['fantasy_team_id'], (float) $highest['bid_amount']);
        } else {
            $this->markUnsold($auctionId, $playerId);
        }

        return [
            'player_id' => $playerId,
            'sold'      => $highest !== null,
        ];
    }

    /**
     * Assegna il giocatore alla squadra vincente.
     */
    public function assignPlayer(int $auctionId, int $playerId, int $teamId, float $price): void
    {
        $this->teamPlayerModel->insert([
            'fantasy_team_id' => $teamId,
            'player_id'       => $playerId,
            'purchase_price'  => $price,
        ]);

        $this->creditService->deduct($teamId, $price);

        $auctionPlayer = $this->auctionPlayerModel
            ->where('auction_id', $auctionId)
            ->where('player_id', $playerId)
            ->first();

        if ($auctionPlayer) {
            $this->auctionPlayerModel->update($auctionPlayer['id'], [
                'status'          => 'sold',
                'sold_to_team_id' => $teamId,
                'sold_price'      => $price,
            ]);
        }

        $this->logEvent($auctionId, 'player_sold', [
            'player_id' => $playerId,
            'team_id'   => $teamId,
            'price'     => $price,
        ]);
        Events::trigger('player_sold', [
            'auction_id'  => $auctionId,
            'player_id'   => $playerId,
            'team_id'     => $teamId,
            'price'       => $price,
        ]);
    }

    /**
     * Marca giocatore come invenduto.
     */
    protected function markUnsold(int $auctionId, int $playerId): void
    {
        $auctionPlayer = $this->auctionPlayerModel
            ->where('auction_id', $auctionId)
            ->where('player_id', $playerId)
            ->first();

        if ($auctionPlayer) {
            $this->auctionPlayerModel->update($auctionPlayer['id'], [
                'status' => 'unsold',
            ]);
        }

        $this->logEvent($auctionId, 'player_unsold', [
            'player_id' => $playerId,
        ]);
    }

    /**
     * Completa l'asta.
     */
    public function finishAuction(int $auctionId): array
    {
        $this->auctionModel->update($auctionId, [
            'status'   => 'completed',
            'ended_at' => date('Y-m-d H:i:s'),
            'current_player_id' => null,
            'current_bid'       => 0,
            'current_team_id'   => null,
        ]);

        $this->logEvent($auctionId, 'auction_completed', ['auction_id' => $auctionId]);
        Events::trigger('auction_completed', ['auction_id' => $auctionId]);

        return [
            'status' => 'completed',
        ];
    }

    /**
     * Pausa / Riprende asta (admin).
     */
    public function pauseAuction(int $auctionId): void
    {
        $auction = $this->auctionModel->find($auctionId);
        if (!$auction || $auction['status'] !== 'live') {
            throw new \RuntimeException('Asta non attiva');
        }

        $this->auctionModel->update($auctionId, ['status' => 'paused']);
        $this->timerService->pause($auctionId);
        $this->logEvent($auctionId, 'auction_paused', ['auction_id' => $auctionId]);
        Events::trigger('auction_paused', ['auction_id' => $auctionId]);
    }

    public function resumeAuction(int $auctionId): void
    {
        $auction = $this->auctionModel->find($auctionId);
        if (!$auction || $auction['status'] !== 'paused') {
            throw new \RuntimeException('Asta non in pausa');
        }

        $this->auctionModel->update($auctionId, ['status' => 'live']);
        $this->timerService->resume($auctionId);
        $this->logEvent($auctionId, 'auction_resumed', ['auction_id' => $auctionId]);
        Events::trigger('auction_resumed', ['auction_id' => $auctionId]);
    }

    /**
     * Salva un evento nel log.
     */
    protected function logEvent(int $auctionId, string $type, array $payload): void
    {
        $this->auctionLogModel->insert([
            'auction_id' => $auctionId,
            'type'       => $type,
            'payload'    => json_encode($payload),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
