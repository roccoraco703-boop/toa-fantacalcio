<?php

namespace Engine\Services;

class DefenseModifierService
{
    /**
     * Calcola il bonus modificatore difesa in base alla media voti dei difensori.
     *
     * @param array $defenders  Array di voti dei difensori titolari (es. [6.5, 7, 5.5, 6])
     * @return int  Bonus punti da aggiungere al punteggio squadra
     */
    public function calculate(array $defenders): int
    {
        if (empty($defenders)) {
            return 0;
        }

        $average = array_sum($defenders) / count($defenders);

        if ($average >= 7) {
            return 3;
        }

        if ($average >= 6.5) {
            return 1;
        }

        return 0;
    }

    /**
     * Calcola media e bonus in un solo passaggio (per debug/visualizzazione).
     *
     * @return array ['average'=>float, 'bonus'=>int]
     */
    public function detail(array $defenders): array
    {
        if (empty($defenders)) {
            return ['average' => 0, 'bonus' => 0];
        }

        $average = array_sum($defenders) / count($defenders);
        $bonus   = $this->calculate($defenders);

        return [
            'average' => round($average, 2),
            'bonus'   => $bonus,
        ];
    }
}
