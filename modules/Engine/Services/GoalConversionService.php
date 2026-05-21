<?php

namespace Modules\Engine\Services;

class GoalConversionService
{
    public function convert(float $points): int
    {
        if ($points < 66) {
            return 0;
        }

        return floor(($points - 66) / 6) + 1;
    }
}