<?php

namespace App\Services;

use InvalidArgumentException;

class SmartUtility
{
    public static function calculate(float $value, bool $isCost, float $min, float $max): float
    {
        if ($max < $min) {
            throw new InvalidArgumentException('The maximum SMART score must not be less than the minimum.');
        }

        if ($max === $min) {
            return 1.0;
        }

        return $isCost
            ? ($max - $value) / ($max - $min)
            : ($value - $min) / ($max - $min);
    }
}
