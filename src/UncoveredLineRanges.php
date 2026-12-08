<?php

declare(strict_types=1);

namespace Mridang\PHPUnitReporters;

/**
 * Compresses lists of uncovered line numbers into ranges.
 */
final class UncoveredLineRanges
{
    /**
     * Formats line numbers as comma-separated ranges, such as "3,5-8".
     *
     * @param list<int> $lines The line numbers, in any order.
     *
     * @return string The compressed ranges, or an empty string when there are none.
     */
    public static function compress(array $lines): string
    {
        if ($lines === []) {
            return '';
        }

        sort($lines);
        $ranges = [];
        $start = $lines[0];
        $end = $start;

        foreach (array_slice($lines, 1) as $line) {
            if ($line === $end + 1) {
                $end = $line;
                continue;
            }
            $ranges[] = $start === $end ? (string) $start : $start . '-' . $end;
            $start = $line;
            $end = $line;
        }
        $ranges[] = $start === $end ? (string) $start : $start . '-' . $end;

        return implode(',', $ranges);
    }
}
