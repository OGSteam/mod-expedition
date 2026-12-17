<?php

use PHPUnit\Framework\TestCase;

define('IN_SPYOGAME', true);
require_once __DIR__ . '/../functions.php';

final class PositionTest extends TestCase
{
    public function testExpeditionPositionUsesSlotSixteen(): void
    {
        self::assertSame('1:1:16', getPosition(1, 1));
        self::assertSame('9:499:16', getPosition(9, 499));
    }
}
