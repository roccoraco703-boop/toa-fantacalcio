<?php

namespace Modules\Auctions\Services;

use Modules\Teams\Models\FantasyTeamModel;
use Modules\Teams\Models\FantasyTeamPlayerModel;

class CreditService
{
    protected $teamModel;
    protected $teamPlayerModel;

    public function __construct()
    {
        $this->teamModel       = new FantasyTeamModel();
        $this->teamPlayerModel = new FantasyTeamPlayerModel();
    }

    public function getRemainingBudget(int $teamId): float
    {
        $team = $this->teamModel->find($teamId);
        if (!$team) {
            return 0.0;
        }

        return (float) ($team['budget_remaining'] ?? 0);
    }

    public function deduct(int $teamId, float $amount): void
    {
        $team = $this->teamModel->find($teamId);
        if (!$team) {
            return;
        }

        $current = (float) ($team['budget_remaining'] ?? 0);
        $newBudget = max(0.0, $current - $amount);

        $this->teamModel->update($teamId, ['budget_remaining' => $newBudget]);
    }
}
