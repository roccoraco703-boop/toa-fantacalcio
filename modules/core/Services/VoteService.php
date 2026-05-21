<?php

namespace Modules\Core\Services;

use CodeIgniter\Events\Events;
use Modules\Matchdays\Models\PlayerVoteModel;

class VoteService
{
    /**
     * Calcola il punteggio finale di un giocatore.
     */
    public static function calculateFinalScore(array $voteData): float
    {
        $vote         = (float) ($voteData['vote'] ?? 0);
        $goals        = (int) ($voteData['goals'] ?? 0);
        $assists      = (int) ($voteData['assists'] ?? 0);
        $yellowCards  = (int) ($voteData['yellow_cards'] ?? 0);
        $redCards     = (int) ($voteData['red_cards'] ?? 0);
        $cleanSheet   = (int) ($voteData['clean_sheet'] ?? 0);
        $bonus        = (int) ($voteData['bonus'] ?? 0);
        $malus        = (int) ($voteData['malus'] ?? 0);

        // Fantacalcio standard scoring
        $goalPoints   = $goals * 3;
        $assistPoints = $assists * 1;
        $yellowPoints = $yellowCards * -0.5;
        $redPoints    = $redCards * -1;
        $csPoints     = $cleanSheet * 1;

        $finalScore = $vote + $goalPoints + $assistPoints + $yellowPoints + $redPoints + $csPoints + $bonus - $malus;

        return round($finalScore, 2);
    }

    /**
     * Salva i voti di una giornata calcolando il punteggio finale.
     */
    public static function saveVotes(int $matchdayId, array $votes): void
    {
        $model = new PlayerVoteModel();

        foreach ($votes as $vote) {
            $vote['matchday_id'] = $matchdayId;
            $vote['final_score'] = self::calculateFinalScore($vote);

            $existing = $model
                ->where('matchday_id', $matchdayId)
                ->where('player_id', $vote['player_id'])
                ->first();

            if ($existing) {
                $model->update($existing['id'], $vote);
            } else {
                $model->insert($vote);
            }
        }

        Events::trigger('vote_saved', [
            'matchday_id' => $matchdayId,
            'votes_count' => count($votes),
        ]);
    }

    /**
     * Restituisce il voto di un giocatore per la giornata più recente.
     */
    public static function getVote(int $playerId): ?array
    {
        $model = new PlayerVoteModel();

        return $model
            ->where('player_id', $playerId)
            ->orderBy('matchday_id', 'DESC')
            ->first();
    }

    /**
     * Restituisce tutti i voti di una giornata.
     */
    public static function getByMatchday(int $matchdayId): array
    {
        $model = new PlayerVoteModel();

        return $model
            ->where('matchday_id', $matchdayId)
            ->findAll();
    }
}
