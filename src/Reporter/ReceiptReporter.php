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
use PHPUnit\TestRunner;

/**
 * @internal
 *
 * @see https://github.com/sebastianbergmann/phpunit/blob/13.5.6/src/TextUI/Output/Compact/ReceiptPrinter.php
 * @see https://github.com/sebastianbergmann/phpunit/blob/13.5.6/src/Runner/Receipt/OutcomeBuilder.php
 */
final class ReceiptReporter
{
    private ?\DateTimeImmutable $startTime = null;
    private ?Event\Telemetry\HRTime $executionStartTime = null;
    private ?Event\Telemetry\HRTime $executionFinishTime = null;
    private bool $executionWasAborted = false;

    /**
     * @param list<string>            $arguments        the arguments that phpunit/phpunit was invoked with, including the name of the script
     * @param list<string>            $bootstrapScripts
     * @param list<string>            $extensionClasses
     * @param list<string>            $extensionPhars
     * @param array<string, bool|int> $stopOnSettings   the values of the --stop-on-* options, keyed by the name of the method of the configuration of phpunit/phpunit that returns them
     */
    public function __construct(
        private readonly Output\Printer $printer,
        private readonly Output\CompactRenderer $compactRenderer,
        private readonly ?string $phar,
        private readonly ?string $pharChecksum,
        private readonly array $arguments,
        private readonly string $workingDirectory,
        private readonly ?string $configurationFile,
        private readonly ?string $configurationFileChecksum,
        private readonly array $bootstrapScripts,
        private readonly array $extensionClasses,
        private readonly array $extensionPhars,
        private readonly array $stopOnSettings,
    ) {
    }

    public function applicationStarted(\DateTimeImmutable $time): void
    {
        $this->startTime = $time;
    }

    public function testRunnerExecutionStarted(Event\Telemetry\HRTime $time): void
    {
        $this->executionStartTime = $time;
    }

    public function testRunnerExecutionAborted(): void
    {
        $this->executionWasAborted = true;
    }

    public function testRunnerExecutionFinished(Event\Telemetry\HRTime $time): void
    {
        $this->executionFinishTime = $time;
    }

    public function print(
        \DateTimeImmutable $endTime,
        int $shellExitCode,
        TestRunner\TestResult\TestResult $result,
    ): void {
        $startTime = $this->startTime;

        if (!$startTime instanceof \DateTimeImmutable) {
            $startTime = $endTime;
        }

        $lines = [
            [
                'PHAR',
                $this->phar(),
            ],
            [
                'Arguments',
                $this->arguments(),
            ],
            [
                'Working directory',
                $this->workingDirectory,
            ],
            [
                'Configuration',
                $this->configuration(),
            ],
            [
                'Bootstrap',
                \implode(
                    ', ',
                    \array_map(
                        $this->compactRenderer->path(...),
                        $this->bootstrapScripts,
                    ),
                ),
            ],
            [
                'Extensions',
                \implode(
                    ', ',
                    [
                        ...$this->extensionClasses,
                        ...\array_map(
                            $this->compactRenderer->path(...),
                            $this->extensionPhars,
                        ),
                    ],
                ),
            ],
            [
                'Started',
                self::time($startTime),
            ],
            [
                'Ended',
                \sprintf(
                    '%s (%s)',
                    self::time($endTime),
                    $this->status($result),
                ),
            ],
            [
                'Duration',
                \sprintf(
                    '%.3F seconds',
                    $this->duration(),
                ),
            ],
            [
                'Shell exit code',
                (string) $shellExitCode,
            ],
            [
                'Tests',
                self::tests($result),
            ],
            [
                'Issues triggered by tests',
                self::issues(
                    [
                        \count($result->errors()),
                        'error',
                    ],
                    [
                        \count($result->deprecations()) + \count($result->phpDeprecations()),
                        'deprecation',
                    ],
                    [
                        \count($result->notices()) + \count($result->phpNotices()),
                        'notice',
                    ],
                    [
                        \count($result->warnings()) + \count($result->phpWarnings()),
                        'warning',
                    ],
                    [
                        $result->numberOfTestsWithTestTriggeredPhpunitErrorEvents(),
                        'PHPUnit error',
                    ],
                    [
                        $result->numberOfTestsWithTestTriggeredPhpunitDeprecationEvents(),
                        'PHPUnit deprecation',
                    ],
                    [
                        self::number(
                            $result,
                            'numberOfTestsWithTestTriggeredPhpunitNoticeEvents',
                        ),
                        'PHPUnit notice',
                    ],
                    [
                        $result->numberOfTestsWithTestTriggeredPhpunitWarningEvents(),
                        'PHPUnit warning',
                    ],
                ),
            ],
            [
                'Issues triggered by the test runner',
                self::issues(
                    [
                        self::numberOfEvents(
                            $result,
                            'testRunnerTriggeredIssueErrorEvents',
                        ),
                        'error',
                    ],
                    [
                        self::numberOfEvents(
                            $result,
                            'testRunnerTriggeredIssueDeprecationEvents',
                        ) + self::numberOfEvents(
                            $result,
                            'testRunnerTriggeredIssuePhpDeprecationEvents',
                        ),
                        'deprecation',
                    ],
                    [
                        self::numberOfEvents(
                            $result,
                            'testRunnerTriggeredIssueNoticeEvents',
                        ) + self::numberOfEvents(
                            $result,
                            'testRunnerTriggeredIssuePhpNoticeEvents',
                        ),
                        'notice',
                    ],
                    [
                        self::numberOfEvents(
                            $result,
                            'testRunnerTriggeredIssueWarningEvents',
                        ) + self::numberOfEvents(
                            $result,
                            'testRunnerTriggeredIssuePhpWarningEvents',
                        ),
                        'warning',
                    ],
                    [
                        $result->numberOfTestRunnerTriggeredDeprecationEvents(),
                        'PHPUnit deprecation',
                    ],
                    [
                        self::number(
                            $result,
                            'numberOfTestRunnerTriggeredNoticeEvents',
                        ),
                        'PHPUnit notice',
                    ],
                    [
                        $result->numberOfTestRunnerTriggeredWarningEvents(),
                        'PHPUnit warning',
                    ],
                ),
            ],
        ];

        $parts = [
            $this->compactRenderer->headerWithoutTitle('RECEIPT'),
        ];

        foreach ($lines as [$label, $value]) {
            if ('' === $value) {
                continue;
            }

            $parts[] = $this->compactRenderer->labelledLine(
                $label,
                $value,
            );
        }

        $this->printer->print(\implode(
            '',
            $parts,
        ));
    }

    private function phar(): string
    {
        if (null === $this->phar) {
            return '';
        }

        if (null === $this->pharChecksum) {
            return $this->compactRenderer->path($this->phar);
        }

        return \sprintf(
            '%s (SHA-256: %s)',
            $this->compactRenderer->path($this->phar),
            $this->pharChecksum,
        );
    }

    /**
     * @see https://github.com/sebastianbergmann/phpunit/blob/13.5.6/src/Runner/Receipt/InvocationBuilder.php
     */
    private function arguments(): string
    {
        $arguments = $this->arguments;

        if (
            isset($arguments[0])
            && !\str_starts_with($arguments[0], '-')
        ) {
            \array_shift($arguments);
        }

        return \implode(
            ' ',
            \array_map(
                self::argument(...),
                $arguments,
            ),
        );
    }

    private function configuration(): string
    {
        if (null === $this->configurationFile) {
            return '';
        }

        if (null === $this->configurationFileChecksum) {
            return $this->compactRenderer->path($this->configurationFile);
        }

        return \sprintf(
            '%s (SHA-256: %s)',
            $this->compactRenderer->path($this->configurationFile),
            $this->configurationFileChecksum,
        );
    }

    /**
     * @see https://github.com/sebastianbergmann/phpunit/blob/13.5.6/src/Runner/TestResult/Facade.php
     */
    private function status(TestRunner\TestResult\TestResult $result): string
    {
        if (!$this->executionWasAborted) {
            return 'completed';
        }

        $numberOfErrors = $result->numberOfTestErroredEvents();
        $numberOfFailures = $result->numberOfTestFailedEvents();
        $numberOfWarnings = $result->numberOfWarnings();
        $numberOfRiskyTests = $result->numberOfTestsWithTestConsideredRiskyEvents();

        $counts = [
            'defect' => $numberOfErrors + $numberOfFailures + $numberOfWarnings + $numberOfRiskyTests,
            'deprecation' => \count($result->deprecations()) + \count($result->phpDeprecations()),
            'error' => $numberOfErrors,
            'failure' => $numberOfFailures,
            'incomplete' => $result->numberOfTestMarkedIncompleteEvents(),
            'notice' => $result->numberOfNotices(),
            'risky' => $numberOfRiskyTests,
            'skipped' => self::number(
                $result,
                'numberOfTestSkippedByTestSuiteSkippedEvents',
            ) + $result->numberOfTestSkippedEvents(),
            'warning' => $numberOfWarnings,
        ];

        $conditions = [
            [
                'defect',
                'Defect',
            ],
            [
                'error',
                'Error',
            ],
            [
                'failure',
                'Failure',
            ],
            [
                'warning',
                'Warning',
            ],
            [
                'risky',
                'Risky',
            ],
            [
                'deprecation',
                'Deprecation',
            ],
            [
                'notice',
                'Notice',
            ],
            [
                'incomplete',
                'Incomplete',
            ],
            [
                'skipped',
                'Skipped',
            ],
        ];

        foreach ($conditions as [$condition, $name]) {
            $threshold = $this->stopOnThreshold($name);

            if (
                0 < $threshold
                && $threshold <= $counts[$condition]
            ) {
                return \sprintf(
                    'stopped by --stop-on-%s',
                    $condition,
                );
            }
        }

        return 'stopped';
    }

    /**
     * @see https://github.com/sebastianbergmann/phpunit/blob/13.2.0/src/TextUI/Configuration/Configuration.php
     */
    private function stopOnThreshold(string $name): int
    {
        $thresholdKey = \sprintf(
            'stopOn%sThreshold',
            $name,
        );

        if (\array_key_exists($thresholdKey, $this->stopOnSettings)) {
            return (int) $this->stopOnSettings[$thresholdKey];
        }

        $key = \sprintf(
            'stopOn%s',
            $name,
        );

        if (
            \array_key_exists($key, $this->stopOnSettings)
            && true === $this->stopOnSettings[$key]
        ) {
            return 1;
        }

        return 0;
    }

    private function duration(): float
    {
        if (
            !$this->executionStartTime instanceof Event\Telemetry\HRTime
            || !$this->executionFinishTime instanceof Event\Telemetry\HRTime
        ) {
            return 0.0;
        }

        return $this->executionFinishTime->duration($this->executionStartTime)->asFloat();
    }

    private static function argument(string $argument): string
    {
        if (1 === \preg_match('/^[A-Za-z0-9_.,:=\/\\\\@%+-]+$/', $argument)) {
            return $argument;
        }

        return \sprintf(
            "'%s'",
            \str_replace(
                "'",
                "'\\''",
                $argument,
            ),
        );
    }

    private static function time(\DateTimeImmutable $time): string
    {
        return $time->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d\TH:i:sP');
    }

    private static function tests(TestRunner\TestResult\TestResult $result): string
    {
        $counts = [
            \sprintf(
                '%d run',
                $result->numberOfTestsRun(),
            ),
            self::count(
                $result->numberOfAssertions(),
                'assertion',
            ),
        ];

        $optionalCounts = [
            [
                $result->numberOfTestErroredEvents(),
                'errored',
            ],
            [
                $result->numberOfTestFailedEvents(),
                'failed',
            ],
            [
                self::number(
                    $result,
                    'numberOfTestSkippedByTestSuiteSkippedEvents',
                ) + $result->numberOfTestSkippedEvents(),
                'skipped',
            ],
            [
                $result->numberOfTestMarkedIncompleteEvents(),
                'incomplete',
            ],
            [
                $result->numberOfTestsWithTestConsideredRiskyEvents(),
                'risky',
            ],
        ];

        foreach ($optionalCounts as [$count, $label]) {
            if (0 < $count) {
                $counts[] = \sprintf(
                    '%d %s',
                    $count,
                    $label,
                );
            }
        }

        return \implode(
            ', ',
            $counts,
        );
    }

    /**
     * @param array{0: int, 1: string} ...$issueCounts
     */
    private static function issues(array ...$issueCounts): string
    {
        $counts = [];

        foreach ($issueCounts as [$count, $singular]) {
            if (0 < $count) {
                $counts[] = self::count(
                    $count,
                    $singular,
                );
            }
        }

        return \implode(
            ', ',
            $counts,
        );
    }

    private static function count(
        int $count,
        string $singular,
    ): string {
        if (1 === $count) {
            return \sprintf(
                '1 %s',
                $singular,
            );
        }

        return \sprintf(
            '%d %ss',
            $count,
            $singular,
        );
    }

    /**
     * @see https://github.com/sebastianbergmann/phpunit/blob/12.1.0/src/Runner/TestResult/TestResult.php
     */
    private static function number(
        TestRunner\TestResult\TestResult $result,
        string $methodName,
    ): int {
        if (!\method_exists($result, $methodName)) {
            return 0;
        }

        $number = $result->{$methodName}();

        if (!\is_int($number)) {
            return 0;
        }

        return $number;
    }

    /**
     * @see https://github.com/sebastianbergmann/phpunit/blob/13.2.0/src/Runner/TestResult/TestResult.php
     */
    private static function numberOfEvents(
        TestRunner\TestResult\TestResult $result,
        string $methodName,
    ): int {
        if (!\method_exists($result, $methodName)) {
            return 0;
        }

        $events = $result->{$methodName}();

        if (!\is_array($events)) {
            return 0;
        }

        return \count($events);
    }
}
