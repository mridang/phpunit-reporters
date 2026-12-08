<?php

declare(strict_types=1);

namespace Mridang\PHPUnitReporters;

/**
 * Default values used when reading coverage reports.
 */
final class ReportDefaults
{
    /** The clover.xml path read when no cloverPath parameter is given. */
    public const string CLOVER_PATH = 'build/coverage/clover.xml';
}
