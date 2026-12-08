<?php

declare(strict_types=1);

namespace Mridang\PHPUnitReporters;

/**
 * Builds labels for rows of the coverage table.
 */
final class ReportLabel
{
    /**
     * Returns a name padded with spaces on the right to the given width.
     *
     * @param string $name  The name to label.
     * @param int    $width The minimum width of the label.
     *
     * @return string The padded label.
     */
    public static function label(string $name, int $width): string
    {
        return self::pad($name, $width);
    }

    /**
     * Pads a name with spaces on the right up to the given width.
     *
     * @param string $name  The name to pad.
     * @param int    $width The minimum width.
     *
     * @return string The padded name.
     */
    private static function pad(string $name, int $width): string
    {
        return str_pad($name, $width);
    }
}
