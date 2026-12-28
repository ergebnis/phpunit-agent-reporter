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

namespace Ergebnis\PHPUnit\AgentReporter\Test\Unit\Subscriber\Application;

use Ergebnis\PHPUnit\AgentReporter\Output;
use Ergebnis\PHPUnit\AgentReporter\Reporter;
use Ergebnis\PHPUnit\AgentReporter\Subscriber;
use Ergebnis\PHPUnit\AgentReporter\Test;
use PHPUnit\Event;
use PHPUnit\Framework;

#[Framework\Attributes\CoversClass(Subscriber\Application\ApplicationStartedSubscriber::class)]
#[Framework\Attributes\RequiresPhpunit('< 11.0.0')]
#[Framework\Attributes\UsesClass(Output\CompactRenderer::class)]
#[Framework\Attributes\UsesClass(Output\Printer::class)]
#[Framework\Attributes\UsesClass(Output\Sanitizer::class)]
#[Framework\Attributes\UsesClass(Reporter\ReceiptReporter::class)]
final class ApplicationStartedSubscriberTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testNotifyRecordsTimeWhenEventWasEmitted(): void
    {
        $output = self::outputStream();

        $receiptReporter = self::receiptReporter($output);

        $subscriber = new Subscriber\Application\ApplicationStartedSubscriber($receiptReporter);

        [$seconds, $nanoseconds] = \hrtime();

        $secondsSinceEvent = \min(
            $seconds,
            60,
        );

        $subscriber->notify(new Event\Application\Started(
            self::telemetryInfoAt(Event\Telemetry\HRTime::fromSecondsAndNanoseconds(
                $seconds - $secondsSinceEvent,
                $nanoseconds,
            )),
            new Event\Runtime\Runtime(),
        ));

        $now = new \DateTimeImmutable();

        $receiptReporter->print(
            $now,
            0,
            self::emptyTestResult(),
        );

        \rewind($output);

        $contents = \stream_get_contents($output);

        self::assertIsString($contents);
        $result = \preg_match(
            '/^Started: (\S+)$/m',
            $contents,
            $matches,
        );

        self::assertSame(1, $result);
        self::assertArrayHasKey(1, $matches);

        $startTime = new \DateTimeImmutable($matches[1]);

        $secondsBeforeNow = $now->getTimestamp() - $startTime->getTimestamp();

        self::assertGreaterThanOrEqual($secondsSinceEvent - 1, $secondsBeforeNow);
        self::assertLessThanOrEqual($secondsSinceEvent + 1, $secondsBeforeNow);
    }
}
