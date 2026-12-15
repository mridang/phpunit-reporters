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
final class JestReporterExtension implements Extension
{
    /** @var string The default clover path. */
    public const DEFAULT_PATH = 'build/coverage/clover.xml';

    /**
     * Returns the name of the extension.
     *
     * @return string The name.
     */
    public function name(): string
    {
        return 'jest';
    }

    /**
     * Returns the clover path.
     *
     * @param string $dir The directory.
     *
     * @return string The path.
     */
    public function path(string $dir): string
    {
        return $dir . '/clover.xml';
    }

    /**
     * Registers the subscriber that prints the coverage table.
     *
     * Reads the optional cloverPath parameter, defaulting to build/coverage/clover.xml.
     */
    #[\Override]
    public function bootstrap(Configuration $configuration, Facade $facade, ParameterCollection $parameters): void
    {
        $cloverPath = $parameters->has('cloverPath')
            ? $parameters->get('cloverPath')
            : 'build/coverage/clover.xml';

        $facade->registerSubscribers(
            new JestReporterSubscriber($cloverPath)
        );
    }
}
