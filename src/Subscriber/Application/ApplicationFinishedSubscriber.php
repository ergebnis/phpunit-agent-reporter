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
use PHPUnit\TestRunner;

/**
 * @internal
 *
 * @see https://github.com/sebastianbergmann/phpunit/blob/13.4.0/src/TextUI/Application.php
 */
final class ApplicationFinishedSubscriber implements Event\Application\FinishedSubscriber
{
    public function __construct(
        private readonly Reporter\ResultReporter $resultReporter,
        private readonly Reporter\ReceiptReporter $receiptReporter,
    ) {
    }

    public function notify(Event\Application\Finished $event): void
    {
        $result = TestRunner\TestResult\Facade::result();

        $this->resultReporter->print($result);
        $this->receiptReporter->print(
            new \DateTimeImmutable(),
            $event->shellExitCode(),
            $result,
        );
    }
}
