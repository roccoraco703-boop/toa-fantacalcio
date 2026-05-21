<?php

namespace Engine\Services;

class TeamScoreService
{
    protected $defenseModifier;

    public function __construct()
    {
        $this->defenseModifier = new DefenseModifierService();
    }

    /**
     * Somma i punteggi dei giocatori e converte in gol (formula classica).
     */
    public function calculate(array $playersScores): array
    {
        $totalPoints = array_sum($playersScores);
        $goals       = $this->pointsToGoals($totalPoints);

        return [
            'points' => $totalPoints,
            'goals'  => $goals,
        ];
    }

    /**
     * Calcola punteggio squadra con modificatore difesa.
     *
     * @param array $playersScores  Punteggi di tutti i giocatori
     * @param array $defenderVotes   Voti dei difensori titolari per il modificatore
     * @return array ['points'=>float, 'defense_bonus'=>int, 'total_points'=>float, 'goals'=>int]
     */
    public function calculateWithDefense(array $playersScores, array $defenderVotes): array
    {
        $basePoints    = array_sum($playersScores);
        $defenseBonus  = $this->defenseModifier->calculate($defenderVotes);
        $totalPoints   = $basePoints + $defenseBonus;
        $goals         = $this->pointsToGoals($totalPoints);

        return [
            'points'        => $basePoints,
            'defense_bonus' => $defenseBonus,
            'total_points'  => $totalPoints,
            'goals'         => $goals,
        ];
    }

    /**
     * Conversione punti → gol (metodo classico fantacalcio).
     *
     * < 66     → 0 gol
     * 66-71.5  → 1 gol
     * 72-77.5  → 2 gol
     * 78-83.5  → 3 gol
     * …
     */
    public function pointsToGoals(float $points): int
    {
        if ($points < 66) {
            return 0;
        }

        return (int) floor(($points - 66) / 6) + 1;
    }
}