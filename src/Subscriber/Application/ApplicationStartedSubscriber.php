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

namespace Ergebnis\PHPUnit\AgentReporter\Subscriber\Application;

use Ergebnis\PHPUnit\AgentReporter\Reporter;
use PHPUnit\Event;

/**
 * @internal
 *
 * @see https://github.com/sebastianbergmann/phpunit/blob/13.5.6/src/Event/Dispatcher/DeferringDispatcher.php
 * @see https://github.com/sebastianbergmann/phpunit/blob/13.5.6/src/Event/Value/Telemetry/SystemStopWatch.php
 */
final class ApplicationStartedSubscriber implements Event\Application\StartedSubscriber
{
    public function __construct(private readonly Reporter\ReceiptReporter $receiptReporter)
    {
    }

    public function notify(Event\Application\Started $event): void
    {
        $startTime = new \DateTimeImmutable();
        $now = \hrtime();

        if (\is_array($now)) {
            $durationSinceEvent = Event\Telemetry\HRTime::fromSecondsAndNanoseconds(...$now)->duration($event->telemetryInfo()->time());

            $interval = new \DateInterval('PT0S');

            $interval->s = $durationSinceEvent->seconds();
            $interval->f = $durationSinceEvent->asFloat() - $durationSinceEvent->seconds();

            $startTime = $startTime->sub($interval);
        }

        $this->receiptReporter->applicationStarted($startTime);
    }
}
