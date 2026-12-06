<?php

declare(strict_types=1);

namespace Mridang\PHPUnitReporters;

/**
 * A single counter.
 */
final class Tally
{
    public function __construct(
        public int $count,
        public int $step,
        public int $limit,
    ) {
    }
}
