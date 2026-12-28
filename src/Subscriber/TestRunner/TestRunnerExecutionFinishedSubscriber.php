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

namespace Ergebnis\PHPUnit\AgentReporter\Subscriber\TestRunner;

use Ergebnis\PHPUnit\AgentReporter\Reporter;
use PHPUnit\Event;

/**
 * @internal
 */
final class TestRunnerExecutionFinishedSubscriber implements Event\TestRunner\ExecutionFinishedSubscriber
{
    public function __construct(
        private readonly Reporter\ProgressReporter $progressReporter,
        private readonly Reporter\ReceiptReporter $receiptReporter,
    ) {
    }

    public function notify(Event\TestRunner\ExecutionFinished $event): void
    {
        $this->progressReporter->testRunnerExecutionFinished();
        $this->receiptReporter->testRunnerExecutionFinished($event->telemetryInfo()->time());
    }
}
