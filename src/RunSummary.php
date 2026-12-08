<?php

declare(strict_types=1);

namespace Mridang\PHPUnitReporters;

/**
 * Describes the outcome of one coverage report run.
 */
final readonly class RunSummary
{
    /**
     * @param int   $fileCount  The number of files in the report.
     * @param float $percentage The overall statement coverage percentage.
     */
    public function __construct(
        public int $fileCount,
        public float $percentage,
    ) {
    }
}
