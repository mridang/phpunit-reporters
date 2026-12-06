<?php

declare(strict_types=1);

namespace Mridang\PHPUnitReporters;

/**
 * Colour band for a coverage percentage.
 */
enum Watermark: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';
    case Unknown = 'unknown';
}
