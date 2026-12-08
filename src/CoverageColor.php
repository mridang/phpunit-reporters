<?php

declare(strict_types=1);

namespace Mridang\PHPUnitReporters;

/**
 * Maps a coverage percentage to the colour used when it is printed.
 */
final class CoverageColor
{
    /**
     * Returns the colour name for a coverage percentage.
     *
     * @param float $percentage The coverage percentage (0.0 to 100.0).
     *
     * @return string One of "red", "yellow" or "green".
     */
    public static function forPercentage(float $percentage): string
    {
        if ($percentage < 50) {
            return 'red';
        }
        if ($percentage < 80) {
            return 'yellow';
        }
        return 'green';
    }
}
