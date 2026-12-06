<?php

declare(strict_types=1);

namespace Mridang\PHPUnitReporters;

/**
 * Shared base for coverage reports.
 */
class ReportBase
{
    /**
     * Names the report.
     */
    public static function label(): string
    {
        return 'report';
    }
}
