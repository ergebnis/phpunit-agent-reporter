<?php

declare(strict_types=1);

/**
 * Copyright (c) 2026-2027 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/phpunit-agent-reporter
 */

namespace Ergebnis\PHPUnit\AgentReporter\Test\EndToEnd\PHPUnit10\WithAiAgentAndInfection\Success;

use PHPUnit\Framework;

final class ExampleTest extends Framework\TestCase
{
    public function testSucceedingOne(): void
    {
        self::assertTrue(true);
    }

    public function testSucceedingTwo(): void
    {
        self::assertSame(1, 1);
    }
}
