<?php

namespace Modules\Core\Services;

use CodeIgniter\Events\Events;
use Modules\Teams\Models\FantasyTeamModel;
use Modules\Transfers\Models\TransferModel;

class TransferService
{
    /**
     * Esegue un trasferimento con controllo budget.
     */
    public static function execute(array $data): array
    {
        $teamModel     = new FantasyTeamModel();
        $transferModel = new TransferModel();

        $teamId = $data['fantasy_team_id'];
        $amount = (int) $data['amount'];

        $team = $teamModel->find($teamId);

        if (!$team) {
            return ['success' => false, 'message' => 'Squadra non trovata'];
        }

        $type = $data['type'];

        // Per acquisto: verifica budget
        if ($type === 'buy' || $type === 'loan') {
            if ((int) $team['budget_remaining'] < $amount) {
                return ['success' => false, 'message' => 'Budget insufficiente'];
            }

            // Decrementa budget
            $teamModel->update($teamId, [
                'budget_remaining' => (int) $team['budget_remaining'] - $amount,
            ]);
        }

        // Per vendita: incrementa budget
        if ($type === 'sell') {
            $teamModel->update($teamId, [
                'budget_remaining' => (int) $team['budget_remaining'] + $amount,
            ]);
        }

        // Registra il trasferimento
        $transferModel->insert($data);

        Events::trigger('transfer_executed', $data);

        return ['success' => true, 'message' => 'Trasferimento completato'];
    }
}
