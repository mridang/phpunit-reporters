<?php

declare(strict_types=1);

namespace Mridang\PHPUnitReporters;

/**
 * Something that can describe itself in one line.
 */
interface Printable
{
    /**
     * Describes the value.
     */
    public function describe(): string;
}
