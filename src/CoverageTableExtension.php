<?php

declare(strict_types=1);

namespace Mridang\PHPUnitReporters;

use PHPUnit\Runner\Extension\Extension;
use PHPUnit\Runner\Extension\Facade;
use PHPUnit\Runner\Extension\ParameterCollection;
use PHPUnit\TextUI\Configuration\Configuration;

/**
 * PHPUnit extension that prints code coverage as a Jest/Istanbul style table.
 *
 * Register it in phpunit.xml under extensions/bootstrap. It reads the clover.xml
 * report at the end of the run, so run PHPUnit with --coverage-clover pointing at
 * the same path as the optional cloverPath parameter
 * (default build/coverage/clover.xml).
 */
final class CoverageTableExtension implements Extension
{
    /**
     * Registers the subscriber that prints the coverage table.
     *
     * Reads the optional cloverPath parameter, defaulting to build/coverage/clover.xml.
     */
    #[\Override]
    public function bootstrap(Configuration $configuration, Facade $facade, ParameterCollection $extensionParameters): void
    {
        $cloverPath = $extensionParameters->has('cloverPath')
            ? $extensionParameters->get('cloverPath')
            : 'build/coverage/clover.xml';

        $facade->registerSubscribers(
            new JestReporterSubscriber($cloverPath)
        );
    }
}
