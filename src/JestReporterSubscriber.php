<?php

declare(strict_types=1);

namespace Mridang\PHPUnitReporters;

use PHPUnit\Event\Application\Finished;
use PHPUnit\Event\Application\FinishedSubscriber;

/**
 * Prints the coverage table once PHPUnit has finished running.
 *
 * @internal Registered by JestReporterExtension; not part of the public API.
 */
final readonly class JestReporterSubscriber implements FinishedSubscriber
{
    /**
     * @param string $cloverPath Path to the clover.xml file to read.
     */
    public function __construct(private string $cloverPath)
    {
    }

    /**
     * Prints the coverage table from the clover.xml report.
     */
    #[\Override]
    public function notify(Finished $event): void
    {
        $reporter = new JestReporter();
        $reporter->printCoverageSummaryExternal($this->cloverPath);
    }
}
