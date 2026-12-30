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

#[Framework\Attributes\CoversClass(Subscriber\TestRunner\TestRunnerExecutionStartedSubscriber::class)]
#[Framework\Attributes\RequiresPhpunit('< 11.0.0')]
#[Framework\Attributes\UsesClass(Output\CompactRenderer::class)]
#[Framework\Attributes\UsesClass(Output\Printer::class)]
#[Framework\Attributes\UsesClass(Output\Sanitizer::class)]
#[Framework\Attributes\UsesClass(Reporter\ReceiptReporter::class)]
final class TestRunnerExecutionStartedSubscriberTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testNotifyRecordsTimeWhenExecutionStarted(): void
    {
        $output = self::outputStream();

        $receiptReporter = self::receiptReporter($output);

        $subscriber = new Subscriber\TestRunner\TestRunnerExecutionStartedSubscriber($receiptReporter);

        $subscriber->notify(new Event\TestRunner\ExecutionStarted(
            self::telemetryInfoAt(Event\Telemetry\HRTime::fromSecondsAndNanoseconds(
                1,
                0,
            )),
            new Event\TestSuite\TestSuiteForTestClass(
                self::class,
                0,
                Event\Code\TestCollection::fromArray([]),
                __FILE__,
                __LINE__,
            ),
        ));

        $receiptReporter->testRunnerExecutionFinished(Event\Telemetry\HRTime::fromSecondsAndNanoseconds(
            3,
            250000000,
        ));

        $receiptReporter->print(
            new \DateTimeImmutable(),
            0,
            self::emptyTestResult(),
        );

        self::assertOutputContainsLine('Duration: 2.250 seconds', $output);
    }
}
