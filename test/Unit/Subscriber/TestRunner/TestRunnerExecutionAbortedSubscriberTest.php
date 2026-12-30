<?php

declare(strict_types=1);

/**
 * Copyright (c) 2026 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/phpunit-agent-reporter
 */

namespace Ergebnis\PHPUnit\AgentReporter\Test\Unit\Subscriber\TestRunner;

use Ergebnis\PHPUnit\AgentReporter\Output;
use Ergebnis\PHPUnit\AgentReporter\Reporter;
use Ergebnis\PHPUnit\AgentReporter\Subscriber;
use Ergebnis\PHPUnit\AgentReporter\Test;
use PHPUnit\Event;
use PHPUnit\Framework;

#[Framework\Attributes\CoversClass(Subscriber\TestRunner\TestRunnerExecutionAbortedSubscriber::class)]
#[Framework\Attributes\RequiresPhpunit('< 11.0.0')]
#[Framework\Attributes\UsesClass(Output\CompactRenderer::class)]
#[Framework\Attributes\UsesClass(Output\Printer::class)]
#[Framework\Attributes\UsesClass(Output\Sanitizer::class)]
#[Framework\Attributes\UsesClass(Reporter\ReceiptReporter::class)]
final class TestRunnerExecutionAbortedSubscriberTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testNotifyRecordsThatExecutionWasAborted(): void
    {
        $output = self::outputStream();

        $receiptReporter = self::receiptReporter($output);

        $subscriber = new Subscriber\TestRunner\TestRunnerExecutionAbortedSubscriber($receiptReporter);

        $subscriber->notify(new Event\TestRunner\ExecutionAborted(self::telemetryInfoAt(Event\Telemetry\HRTime::fromSecondsAndNanoseconds(
            1,
            0,
        ))));

        $receiptReporter->print(
            new \DateTimeImmutable(
                '2026-12-28 14:00:55',
                new \DateTimeZone('UTC'),
            ),
            0,
            self::emptyTestResult(),
        );

        self::assertOutputContainsLine('Ended: 2026-12-28T14:00:55+00:00 (stopped)', $output);
    }
}
