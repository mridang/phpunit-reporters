<?php

declare(strict_types=1);

namespace Mridang\PHPUnitReporters;

/**
 * Colour band for a coverage percentage, from low to high.
 */
enum Watermark: string
{
    case Low = 'low';
    case High = 'good';
    case Unknown = 'unknown';
}
