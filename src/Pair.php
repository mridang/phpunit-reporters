<?php

declare(strict_types=1);

namespace Mridang\PHPUnitReporters;

/**
 * A pair of values.
 *
 * @template T of float
 * @template U
 * @template V
 */
final class Pair
{
    /**
     * @param T $first
     * @param U $second
     */
    public function __construct(
        public readonly mixed $first,
        public readonly mixed $second,
    ) {
    }
}
