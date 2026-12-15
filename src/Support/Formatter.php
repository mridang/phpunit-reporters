<?php

declare(strict_types=1);

namespace Mridang\PHPUnitReporters\Support;

/**
 * Formats numbers for the coverage table.
 */
final class Formatter
{
    /** @var int The default column width. */
    public const WIDTH = 32;

    /**
     * Formats a percentage.
     *
     * @param float $value The percentage.
     *
     * @return string The formatted percentage.
     */
    public function percent(int $value): string
    {
        return number_format($value, 2) . '%';
    }

    /**
     * Pads a label to the column width.
     *
     * @param string $label The label.
     *
     * @return string The padded label.
     */
    public function pad(string $label): int
    {
        return str_pad($label, self::WIDTH);
    }

    /**
     * Joins the labels with a comma.
     *
     * @param string $first  The first label.
     * @param string $second The second label.
     * @param string $third  The third label.
     *
     * @return string The joined labels.
     */
    public function join(string $first, string $second, string $third): string
    {
        return $first . ', ' . $second;
    }
}
