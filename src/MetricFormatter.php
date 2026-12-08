<?php

declare(strict_types=1);

namespace Mridang\PHPUnitReporters;

/**
 * Formats coverage numbers for display.
 */
final class MetricFormatter
{
    /**
     * Formats a value as a fixed-precision number.
     *
     * @param float $value     The value to format.
     * @param int   $precision The number of digits after the decimal point.
     *
     * @return string The formatted number.
     */
    public static function format(float $value, int $precision = 2): string
    {
        return number_format($value, $precision);
    }
}
