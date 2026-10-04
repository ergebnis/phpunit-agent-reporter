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

namespace Ergebnis\PHPUnit\AgentReporter\Reporter;

use Ergebnis\PHPUnit\AgentReporter\Output;
use PHPUnit\Event;
use PHPUnit\Framework;

/**
 * @internal
 *
 * @see https://github.com/sebastianbergmann/phpunit/blob/13.5.2/src/TextUI/Output/Compact/ProgressPrinter/ProgressPrinter.php
 */
final class ProgressReporter
{
    private ?Event\Code\Test $currentTest = null;
    private bool $hasPrintedRecords = false;

    public function __construct(
        private readonly Output\Printer $printer,
        private readonly Output\CompactRenderer $compactRenderer,
        private readonly EventRenderer $eventRenderer,
        private readonly bool $displayUnexpectedOutput,
    ) {
    }

    public function testPreparationStarted(Event\Code\Test $test): void
    {
        $this->currentTest = $test;
    }

    public function testErrored(
        Event\Code\Test $test,
        Event\Code\Throwable $throwable,
    ): void {
        $this->printError(
            $this->eventRenderer->nameOfTest($test),
            $throwable,
        );
    }

    public function testFailed(
        Event\Code\Test $test,
        Event\Code\Throwable $throwable,
    ): void {
        $this->printFailure(
            $this->eventRenderer->nameOfTest($test),
            $throwable,
        );
    }

    /**
     * @see https://github.com/sebastianbergmann/phpunit/blob/13.4.0/src/TextUI/Output/Facade.php
     * @see https://github.com/sebastianbergmann/phpunit/blob/13.4.0/src/TextUI/Output/Default/UnexpectedOutputPrinter.php
     */
    public function testPrintedUnexpectedOutput(string $output): void
    {
        if (!$this->displayUnexpectedOutput) {
            $this->printer->printedElsewhere($output);

            return;
        }

        $title = '';

        if ($this->currentTest instanceof Event\Code\Test) {
            $title = $this->eventRenderer->nameOfTest($this->currentTest);
        }

        $this->printer->print($this->compactRenderer->header(
            'OUTPUT',
            $title,
        ));

        $this->printer->printedElsewhere($output);

        $this->hasPrintedRecords = true;
    }

    /**
     * @see https://github.com/sebastianbergmann/phpunit/blob/12.2.0/src/Event/Events/Test/HookMethod/BeforeFirstTestMethodFailed.php
     * @see https://github.com/sebastianbergmann/phpunit/blob/12.2.0/src/Event/Events/Test/HookMethod/AfterLastTestMethodFailed.php
     */
    public function hookMethodErrored(
        string $testClassName,
        Event\Code\Throwable $throwable,
    ): void {
        if (\is_a($throwable->className(), Framework\AssertionFailedError::class, true)) {
            $this->printFailure(
                $testClassName,
                $throwable,
            );

            return;
        }

        $this->printError(
            $testClassName,
            $throwable,
        );
    }

    public function hookMethodFailed(
        string $testClassName,
        Event\Code\Throwable $throwable,
    ): void {
        $this->printFailure(
            $testClassName,
            $throwable,
        );
    }

    public function testRunnerExecutionFinished(): void
    {
        if ($this->hasPrintedRecords) {
            $this->printer->print(\PHP_EOL);
        }
    }

    private function printError(
        string $title,
        Event\Code\Throwable $throwable,
    ): void {
        $header = $this->compactRenderer->header(
            'ERROR',
            $title,
        );

        $this->printer->print(\sprintf(
            '%s%s',
            $header,
            $this->eventRenderer->throwable($throwable),
        ));

        $this->hasPrintedRecords = true;
    }

    private function printFailure(
        string $title,
        Event\Code\Throwable $throwable,
    ): void {
        $body = $throwable->description();

        if (\str_starts_with($body, 'AssertionError: ')) {
            $body = \mb_substr(
                $body,
                \mb_strlen('AssertionError: '),
            );
        }

        $header = $this->compactRenderer->header(
            'FAILURE',
            $title,
        );

        $this->printer->print(\sprintf(
            '%s%s%s',
            $header,
            $this->compactRenderer->body(\trim($body)),
            $this->compactRenderer->stackTrace($throwable->stackTrace()),
        ));

        $this->hasPrintedRecords = true;
    }
}
