<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ZzSpikeTest extends TestCase
{
    public function testSpike(): void
    {
        $this->assertSame(1, 2);
    }
}
