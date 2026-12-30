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

namespace Ergebnis\PHPUnit\AgentReporter\Test\Unit\Reporter;

use Ergebnis\PHPUnit\AgentReporter\Output;
use Ergebnis\PHPUnit\AgentReporter\Reporter;
use Ergebnis\PHPUnit\AgentReporter\Test;
use PHPUnit\Event;
use PHPUnit\Framework;
use PHPUnit\TestRunner;

#[Framework\Attributes\CoversClass(Reporter\ReceiptReporter::class)]
#[Framework\Attributes\RequiresPhpunit('< 11.0.0')]
#[Framework\Attributes\UsesClass(Output\CompactRenderer::class)]
#[Framework\Attributes\UsesClass(Output\Printer::class)]
#[Framework\Attributes\UsesClass(Output\Sanitizer::class)]
final class ReceiptReporterTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testPrintPrintsReceiptWithAllLinesWhenAllValuesArePresent(): void
    {
        $faker = self::faker();

        $workingDirectory = '/' . $faker->slug();
        $phar = $faker->word() . '.phar';
        $pharChecksum = \hash('sha256', $faker->sentence());
        $configurationFile = $faker->word() . '/phpunit.xml';
        $configurationFileChecksum = \hash('sha256', $faker->sentence());
        $bootstrapScriptOne = $faker->word() . '/autoload.php';
        $bootstrapScriptTwo = '/' . $faker->word() . '/bootstrap.php';
        $extensionClassOne = 'Foo\\' . \ucfirst($faker->word());
        $extensionClassTwo = 'Bar\\' . \ucfirst($faker->word());
        $extensionPhar = $faker->word() . '/' . $faker->word() . '.phar';
        $test = self::testMethod(Event\TestData\TestDataCollection::fromArray([]));

        $output = self::outputStream();

        $receiptReporter = new Reporter\ReceiptReporter(
            new Output\Printer($output),
            new Output\CompactRenderer(
                new Output\Sanitizer(),
                $workingDirectory,
            ),
            $workingDirectory . '/' . $phar,
            $pharChecksum,
            [
                'vendor/bin/phpunit',
                '--configuration=' . $configurationFile,
                '--filter',
                "it's a test",
            ],
            $workingDirectory,
            $workingDirectory . '/' . $configurationFile,
            $configurationFileChecksum,
            [
                $workingDirectory . '/' . $bootstrapScriptOne,
                $bootstrapScriptTwo,
            ],
            [
                $extensionClassOne,
                $extensionClassTwo,
            ],
            [
                $workingDirectory . '/' . $extensionPhar,
            ],
            [
                'stopOnFailure' => false,
            ],
        );

        $receiptReporter->applicationStarted(new \DateTimeImmutable(
            '2026-12-28 15:00:53',
            new \DateTimeZone('Europe/Berlin'),
        ));
        $receiptReporter->testRunnerExecutionStarted(Event\Telemetry\HRTime::fromSecondsAndNanoseconds(
            1,
            0,
        ));
        $receiptReporter->testRunnerExecutionFinished(Event\Telemetry\HRTime::fromSecondsAndNanoseconds(
            2,
            500000000,
        ));

        $info = self::telemetryInfo();

        $receiptReporter->print(
            new \DateTimeImmutable(
                '2026-12-28 14:00:55',
                new \DateTimeZone('UTC'),
            ),
            2,
            self::testResult([
                'deprecations' => [
                    TestRunner\TestResult\Issues\Issue::from(
                        $test->file(),
                        $faker->numberBetween(1, 100),
                        $faker->sentence(),
                        $test,
                    ),
                ],
                'notices' => [
                    TestRunner\TestResult\Issues\Issue::from(
                        $test->file(),
                        $faker->numberBetween(1, 100),
                        $faker->sentence(),
                        $test,
                    ),
                ],
                'numberOfAssertions' => 7,
                'numberOfTestsRun' => 6,
                'phpDeprecations' => [
                    TestRunner\TestResult\Issues\Issue::from(
                        $test->file(),
                        $faker->numberBetween(1, 100),
                        $faker->sentence(),
                        $test,
                    ),
                ],
                'phpNotices' => [
                    TestRunner\TestResult\Issues\Issue::from(
                        $test->file(),
                        $faker->numberBetween(1, 100),
                        $faker->sentence(),
                        $test,
                    ),
                ],
                'phpWarnings' => [
                    TestRunner\TestResult\Issues\Issue::from(
                        $test->file(),
                        $faker->numberBetween(1, 100),
                        $faker->sentence(),
                        $test,
                    ),
                ],
                'testConsideredRiskyEvents' => [
                    $test->id() => [
                        new Event\Test\ConsideredRisky(
                            $info,
                            $test,
                            $faker->sentence(),
                        ),
                    ],
                ],
                'testErroredEvents' => [
                    new Event\Test\Errored(
                        $info,
                        $test,
                        self::throwable(),
                    ),
                ],
                'testFailedEvents' => [
                    new Event\Test\Failed(
                        $info,
                        $test,
                        self::throwable(),
                        null,
                    ),
                ],
                'testMarkedIncompleteEvents' => [
                    new Event\Test\MarkedIncomplete(
                        $info,
                        $test,
                        self::throwable(),
                    ),
                ],
                'testRunnerTriggeredWarningEvents' => [
                    new Event\TestRunner\WarningTriggered(
                        $info,
                        $faker->sentence(),
                    ),
                ],
                'testSkippedEvents' => [
                    new Event\Test\Skipped(
                        $info,
                        $test,
                        $faker->sentence(),
                    ),
                ],
                'testTriggeredPhpunitDeprecationEvents' => [
                    $test->id() => [
                        new Event\Test\PhpunitDeprecationTriggered(
                            $info,
                            $test,
                            $faker->sentence(),
                        ),
                    ],
                ],
                'warnings' => [
                    TestRunner\TestResult\Issues\Issue::from(
                        $test->file(),
                        $faker->numberBetween(1, 100),
                        $faker->sentence(),
                        $test,
                    ),
                ],
            ]),
        );

        $expected = \PHP_EOL . '--- RECEIPT' . \PHP_EOL
            . 'PHAR: ' . $phar . ' (SHA-256: ' . $pharChecksum . ')' . \PHP_EOL
            . "Arguments: --configuration={$configurationFile} --filter 'it'\\''s a test'" . \PHP_EOL
            . 'Working directory: ' . $workingDirectory . \PHP_EOL
            . 'Configuration: ' . $configurationFile . ' (SHA-256: ' . $configurationFileChecksum . ')' . \PHP_EOL
            . 'Bootstrap: ' . $bootstrapScriptOne . ', ' . $bootstrapScriptTwo . \PHP_EOL
            . 'Extensions: ' . $extensionClassOne . ', ' . $extensionClassTwo . ', ' . $extensionPhar . \PHP_EOL
            . 'Started: 2026-12-28T14:00:53+00:00' . \PHP_EOL
            . 'Ended: 2026-12-28T14:00:55+00:00 (completed)' . \PHP_EOL
            . 'Duration: 1.500 seconds' . \PHP_EOL
            . 'Shell exit code: 2' . \PHP_EOL
            . 'Tests: 6 run, 7 assertions, 1 errored, 1 failed, 1 skipped, 1 incomplete, 1 risky' . \PHP_EOL
            . 'Issues triggered by tests: 2 deprecations, 2 notices, 2 warnings, 1 PHPUnit deprecation' . \PHP_EOL
            . 'Issues triggered by the test runner: 1 PHPUnit warning' . \PHP_EOL;

        self::assertOutputIsIdenticalTo($expected, $output);
    }

    public function testPrintPrintsReceiptWithoutLinesThatHaveNoValue(): void
    {
        $faker = self::faker();

        $workingDirectory = '/' . $faker->slug();

        $output = self::outputStream();

        $receiptReporter = new Reporter\ReceiptReporter(
            new Output\Printer($output),
            new Output\CompactRenderer(
                new Output\Sanitizer(),
                $workingDirectory,
            ),
            null,
            null,
            [
                'vendor/bin/phpunit',
            ],
            $workingDirectory,
            null,
            null,
            [],
            [],
            [],
            [],
        );

        $receiptReporter->print(
            new \DateTimeImmutable(
                '2026-12-28 14:00:55',
                new \DateTimeZone('UTC'),
            ),
            0,
            self::testResult([
                'numberOfAssertions' => 1,
                'numberOfTestsRun' => 1,
            ]),
        );

        $expected = \PHP_EOL . '--- RECEIPT' . \PHP_EOL
            . 'Working directory: ' . $workingDirectory . \PHP_EOL
            . 'Started: 2026-12-28T14:00:55+00:00' . \PHP_EOL
            . 'Ended: 2026-12-28T14:00:55+00:00 (completed)' . \PHP_EOL
            . 'Duration: 0.000 seconds' . \PHP_EOL
            . 'Shell exit code: 0' . \PHP_EOL
            . 'Tests: 1 run, 1 assertion' . \PHP_EOL;

        self::assertOutputIsIdenticalTo($expected, $output);
    }

    public function testPrintPrintsPathsWithoutChecksumsWhenChecksumsAreMissing(): void
    {
        $faker = self::faker();

        $workingDirectory = '/' . $faker->slug();
        $phar = '/' . $faker->word() . '/phpunit.phar';
        $configurationFile = $faker->word() . '/phpunit.xml';

        $output = self::outputStream();

        $receiptReporter = new Reporter\ReceiptReporter(
            new Output\Printer($output),
            new Output\CompactRenderer(
                new Output\Sanitizer(),
                $workingDirectory,
            ),
            $phar,
            null,
            [
                '--colors=never',
            ],
            $workingDirectory,
            $workingDirectory . '/' . $configurationFile,
            null,
            [],
            [],
            [],
            [],
        );

        $receiptReporter->print(
            new \DateTimeImmutable(
                '2026-12-28 14:00:55',
                new \DateTimeZone('UTC'),
            ),
            0,
            self::testResult([]),
        );

        $expected = \PHP_EOL . '--- RECEIPT' . \PHP_EOL
            . 'PHAR: ' . $phar . \PHP_EOL
            . 'Arguments: --colors=never' . \PHP_EOL
            . 'Working directory: ' . $workingDirectory . \PHP_EOL
            . 'Configuration: ' . $configurationFile . \PHP_EOL
            . 'Started: 2026-12-28T14:00:55+00:00' . \PHP_EOL
            . 'Ended: 2026-12-28T14:00:55+00:00 (completed)' . \PHP_EOL
            . 'Duration: 0.000 seconds' . \PHP_EOL
            . 'Shell exit code: 0' . \PHP_EOL
            . 'Tests: 0 run, 0 assertions' . \PHP_EOL;

        self::assertOutputIsIdenticalTo($expected, $output);
    }

    public function testPrintPrintsStatusNamingFirstStopOnOptionWhoseThresholdIsReachedWhenExecutionWasAborted(): void
    {
        $faker = self::faker();

        $workingDirectory = '/' . $faker->slug();
        $test = self::testMethod(Event\TestData\TestDataCollection::fromArray([]));

        $output = self::outputStream();

        $receiptReporter = new Reporter\ReceiptReporter(
            new Output\Printer($output),
            new Output\CompactRenderer(
                new Output\Sanitizer(),
                $workingDirectory,
            ),
            null,
            null,
            [],
            $workingDirectory,
            null,
            null,
            [],
            [],
            [],
            [
                'stopOnDefectThreshold' => 3,
                'stopOnErrorThreshold' => 0,
                'stopOnFailureThreshold' => 2,
                'stopOnSkipped' => true,
            ],
        );

        $receiptReporter->testRunnerExecutionAborted();

        $info = self::telemetryInfo();

        $receiptReporter->print(
            new \DateTimeImmutable(
                '2026-12-28 14:00:55',
                new \DateTimeZone('UTC'),
            ),
            1,
            self::testResult([
                'numberOfAssertions' => 2,
                'numberOfTestsRun' => 3,
                'testFailedEvents' => [
                    new Event\Test\Failed(
                        $info,
                        $test,
                        self::throwable(),
                        null,
                    ),
                    new Event\Test\Failed(
                        $info,
                        $test,
                        self::throwable(),
                        null,
                    ),
                ],
                'testSkippedEvents' => [
                    new Event\Test\Skipped(
                        $info,
                        $test,
                        $faker->sentence(),
                    ),
                ],
            ]),
        );

        $expected = \PHP_EOL . '--- RECEIPT' . \PHP_EOL
            . 'Working directory: ' . $workingDirectory . \PHP_EOL
            . 'Started: 2026-12-28T14:00:55+00:00' . \PHP_EOL
            . 'Ended: 2026-12-28T14:00:55+00:00 (stopped by --stop-on-failure)' . \PHP_EOL
            . 'Duration: 0.000 seconds' . \PHP_EOL
            . 'Shell exit code: 1' . \PHP_EOL
            . 'Tests: 3 run, 2 assertions, 2 failed, 1 skipped' . \PHP_EOL;

        self::assertOutputIsIdenticalTo($expected, $output);
    }

    public function testPrintPrintsStatusStoppedWhenExecutionWasAbortedAndNoThresholdIsReached(): void
    {
        $faker = self::faker();

        $workingDirectory = '/' . $faker->slug();

        $output = self::outputStream();

        $receiptReporter = new Reporter\ReceiptReporter(
            new Output\Printer($output),
            new Output\CompactRenderer(
                new Output\Sanitizer(),
                $workingDirectory,
            ),
            null,
            null,
            [],
            $workingDirectory,
            null,
            null,
            [],
            [],
            [],
            [
                'stopOnFailure' => true,
            ],
        );

        $receiptReporter->testRunnerExecutionAborted();

        $receiptReporter->print(
            new \DateTimeImmutable(
                '2026-12-28 14:00:55',
                new \DateTimeZone('UTC'),
            ),
            0,
            self::testResult([]),
        );

        $expected = \PHP_EOL . '--- RECEIPT' . \PHP_EOL
            . 'Working directory: ' . $workingDirectory . \PHP_EOL
            . 'Started: 2026-12-28T14:00:55+00:00' . \PHP_EOL
            . 'Ended: 2026-12-28T14:00:55+00:00 (stopped)' . \PHP_EOL
            . 'Duration: 0.000 seconds' . \PHP_EOL
            . 'Shell exit code: 0' . \PHP_EOL
            . 'Tests: 0 run, 0 assertions' . \PHP_EOL;

        self::assertOutputIsIdenticalTo($expected, $output);
    }

    /**
     * @param 'defect'|'deprecation'|'error'|'failure'|'incomplete'|'notice'|'risky'|'skipped'|'warning' $condition
     * @param array<string, mixed>                                                                       $testResultValues
     */
    #[Framework\Attributes\DataProvider('provideConditionStopOnSettingsAndTestResultValuesThatReachThreshold')]
    public function testPrintPrintsStatusNamingStopOnOptionWhenExecutionWasAbortedAndThresholdIsReached(
        string $condition,
        array $stopOnSettings,
        array $testResultValues,
    ): void {
        $workingDirectory = '/' . self::faker()->slug();

        $output = self::outputStream();

        $receiptReporter = new Reporter\ReceiptReporter(
            new Output\Printer($output),
            new Output\CompactRenderer(
                new Output\Sanitizer(),
                $workingDirectory,
            ),
            null,
            null,
            [],
            $workingDirectory,
            null,
            null,
            [],
            [],
            [],
            $stopOnSettings,
        );

        $receiptReporter->testRunnerExecutionAborted();

        $receiptReporter->print(
            new \DateTimeImmutable(
                '2026-12-28 14:00:55',
                new \DateTimeZone('UTC'),
            ),
            1,
            self::testResult($testResultValues),
        );

        self::assertOutputContainsLine('Ended: 2026-12-28T14:00:55+00:00 (stopped by --stop-on-' . $condition . ')', $output);
    }

    /**
     * @return \Generator<string, array{0: 'defect'|'deprecation'|'error'|'failure'|'incomplete'|'notice'|'risky'|'skipped'|'warning', 1: array<string, bool|int>, 2: array<string, mixed>}>
     */
    public static function provideConditionStopOnSettingsAndTestResultValuesThatReachThreshold(): iterable
    {
        $faker = self::faker();

        $test = self::testMethod(Event\TestData\TestDataCollection::fromArray([]));
        $info = self::telemetryInfo();

        $issue = TestRunner\TestResult\Issues\Issue::from(
            $test->file(),
            $faker->numberBetween(1, 100),
            $faker->sentence(),
            $test,
        );
        $errored = new Event\Test\Errored(
            $info,
            $test,
            self::throwable(),
        );
        $failed = new Event\Test\Failed(
            $info,
            $test,
            self::throwable(),
            null,
        );
        $risky = new Event\Test\ConsideredRisky(
            $info,
            $test,
            $faker->sentence(),
        );

        $values = [
            'defect' => [
                'defect',
                [
                    'stopOnDefectThreshold' => 4,
                ],
                [
                    'testConsideredRiskyEvents' => [
                        $test->id() => [
                            $risky,
                        ],
                    ],
                    'testErroredEvents' => [
                        $errored,
                    ],
                    'testFailedEvents' => [
                        $failed,
                    ],
                    'warnings' => [
                        $issue,
                    ],
                ],
            ],
            'deprecation' => [
                'deprecation',
                [
                    'stopOnDeprecationThreshold' => 2,
                ],
                [
                    'deprecations' => [
                        $issue,
                    ],
                    'phpDeprecations' => [
                        $issue,
                    ],
                ],
            ],
            'error' => [
                'error',
                [
                    'stopOnError' => true,
                ],
                [
                    'testErroredEvents' => [
                        $errored,
                    ],
                ],
            ],
            'failure' => [
                'failure',
                [
                    'stopOnFailure' => true,
                ],
                [
                    'testFailedEvents' => [
                        $failed,
                    ],
                ],
            ],
            'incomplete' => [
                'incomplete',
                [
                    'stopOnIncomplete' => true,
                ],
                [
                    'testMarkedIncompleteEvents' => [
                        new Event\Test\MarkedIncomplete(
                            $info,
                            $test,
                            self::throwable(),
                        ),
                    ],
                ],
            ],
            'notice' => [
                'notice',
                [
                    'stopOnNotice' => true,
                ],
                [
                    'notices' => [
                        $issue,
                    ],
                ],
            ],
            'risky' => [
                'risky',
                [
                    'stopOnRisky' => true,
                ],
                [
                    'testConsideredRiskyEvents' => [
                        $test->id() => [
                            $risky,
                        ],
                    ],
                ],
            ],
            'skipped' => [
                'skipped',
                [
                    'stopOnSkipped' => true,
                ],
                [
                    'testSkippedEvents' => [
                        new Event\Test\Skipped(
                            $info,
                            $test,
                            $faker->sentence(),
                        ),
                    ],
                ],
            ],
            'warning' => [
                'warning',
                [
                    'stopOnWarning' => true,
                ],
                [
                    'warnings' => [
                        $issue,
                    ],
                ],
            ],
        ];

        foreach ($values as $key => $value) {
            yield $key => $value;
        }
    }

    public function testPrintPrintsDurationOfZeroSecondsWhenExecutionHasNotStarted(): void
    {
        $workingDirectory = '/' . self::faker()->slug();

        $output = self::outputStream();

        $receiptReporter = new Reporter\ReceiptReporter(
            new Output\Printer($output),
            new Output\CompactRenderer(
                new Output\Sanitizer(),
                $workingDirectory,
            ),
            null,
            null,
            [],
            $workingDirectory,
            null,
            null,
            [],
            [],
            [],
            [],
        );

        $receiptReporter->testRunnerExecutionFinished(Event\Telemetry\HRTime::fromSecondsAndNanoseconds(
            2,
            0,
        ));

        $receiptReporter->print(
            new \DateTimeImmutable(),
            0,
            self::testResult([]),
        );

        self::assertOutputContainsLine('Duration: 0.000 seconds', $output);
    }

    public function testPrintPrintsDurationOfZeroSecondsWhenExecutionHasNotFinished(): void
    {
        $workingDirectory = '/' . self::faker()->slug();

        $output = self::outputStream();

        $receiptReporter = new Reporter\ReceiptReporter(
            new Output\Printer($output),
            new Output\CompactRenderer(
                new Output\Sanitizer(),
                $workingDirectory,
            ),
            null,
            null,
            [],
            $workingDirectory,
            null,
            null,
            [],
            [],
            [],
            [],
        );

        $receiptReporter->testRunnerExecutionStarted(Event\Telemetry\HRTime::fromSecondsAndNanoseconds(
            1,
            0,
        ));

        $receiptReporter->print(
            new \DateTimeImmutable(),
            0,
            self::testResult([]),
        );

        self::assertOutputContainsLine('Duration: 0.000 seconds', $output);
    }

    /**
     * @param array<string, mixed> $values
     */
    private static function testResult(array $values): TestRunner\TestResult\TestResult
    {
        $defaults = [
            'deprecations' => [],
            'errors' => [],
            'notices' => [],
            'numberOfAssertions' => 0,
            'numberOfIssuesIgnoredByBaseline' => 0,
            'numberOfTests' => 0,
            'numberOfTestsRun' => 0,
            'phpDeprecations' => [],
            'phpNotices' => [],
            'phpWarnings' => [],
            'testConsideredRiskyEvents' => [],
            'testErroredEvents' => [],
            'testFailedEvents' => [],
            'testMarkedIncompleteEvents' => [],
            'testRunnerTriggeredDeprecationEvents' => [],
            'testRunnerTriggeredWarningEvents' => [],
            'testSkippedEvents' => [],
            'testSuiteSkippedEvents' => [],
            'testTriggeredPhpunitDeprecationEvents' => [],
            'testTriggeredPhpunitErrorEvents' => [],
            'testTriggeredPhpunitWarningEvents' => [],
            'warnings' => [],
        ];

        $arguments = \array_merge(
            $defaults,
            $values,
        );

        if (!\array_key_exists('numberOfTests', $values)) {
            $arguments['numberOfTests'] = $arguments['numberOfTestsRun'];
        }

        return new TestRunner\TestResult\TestResult(
            $arguments['numberOfTests'],
            $arguments['numberOfTestsRun'],
            $arguments['numberOfAssertions'],
            $arguments['testErroredEvents'],
            $arguments['testFailedEvents'],
            $arguments['testConsideredRiskyEvents'],
            $arguments['testSuiteSkippedEvents'],
            $arguments['testSkippedEvents'],
            $arguments['testMarkedIncompleteEvents'],
            $arguments['testTriggeredPhpunitDeprecationEvents'],
            $arguments['testTriggeredPhpunitErrorEvents'],
            $arguments['testTriggeredPhpunitWarningEvents'],
            $arguments['testRunnerTriggeredDeprecationEvents'],
            $arguments['testRunnerTriggeredWarningEvents'],
            $arguments['errors'],
            $arguments['deprecations'],
            $arguments['notices'],
            $arguments['warnings'],
            $arguments['phpDeprecations'],
            $arguments['phpNotices'],
            $arguments['phpWarnings'],
            $arguments['numberOfIssuesIgnoredByBaseline'],
        );
    }

    private static function telemetryInfo(): Event\Telemetry\Info
    {
        $snapshot = new Event\Telemetry\Snapshot(
            Event\Telemetry\HRTime::fromSecondsAndNanoseconds(
                0,
                0,
            ),
            Event\Telemetry\MemoryUsage::fromBytes(0),
            Event\Telemetry\MemoryUsage::fromBytes(0),
            new Event\Telemetry\GarbageCollectorStatus(
                0,
                0,
                0,
                0,
                null,
                null,
                null,
                null,
                null,
                null,
                null,
                null,
            ),
        );

        return new Event\Telemetry\Info(
            $snapshot,
            Event\Telemetry\Duration::fromSecondsAndNanoseconds(
                0,
                0,
            ),
            Event\Telemetry\MemoryUsage::fromBytes(0),
            Event\Telemetry\Duration::fromSecondsAndNanoseconds(
                0,
                0,
            ),
            Event\Telemetry\MemoryUsage::fromBytes(0),
        );
    }

    private static function throwable(): Event\Code\Throwable
    {
        $faker = self::faker();

        return new Event\Code\Throwable(
            \RuntimeException::class,
            $faker->sentence(),
            $faker->sentence(),
            '',
            null,
        );
    }
}
