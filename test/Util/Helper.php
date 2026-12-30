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

namespace Ergebnis\PHPUnit\AgentReporter\Test\Util;

use Ergebnis\PHPUnit\AgentReporter\Output;
use Ergebnis\PHPUnit\AgentReporter\Reporter;
use Faker\Factory;
use Faker\Generator;
use PHPUnit\Event;
use PHPUnit\Metadata;
use PHPUnit\TestRunner;

trait Helper
{
    final protected static function faker(string $locale = 'en_US'): Generator
    {
        /**
         * @var array<string, Generator> $fakers
         */
        static $fakers = [];

        if (!\array_key_exists($locale, $fakers)) {
            $faker = Factory::create($locale);

            $faker->seed(9001);

            $fakers[$locale] = $faker;
        }

        return $fakers[$locale];
    }

    /**
     * @return resource
     */
    final protected static function outputStream()
    {
        $output = \fopen(
            'php://memory',
            'w+b',
        );

        self::assertIsResource($output);

        return $output;
    }

    /**
     * @param resource $output
     */
    final protected static function assertOutputIsIdenticalTo(
        string $expected,
        $output,
    ): void {
        self::assertIsResource($output);

        \rewind($output);

        self::assertSame($expected, \stream_get_contents($output));
    }

    final protected static function testMethod(Event\TestData\TestDataCollection $testData): Event\Code\TestMethod
    {
        $faker = self::faker();

        $className = self::class;
        $methodName = 'test' . \ucfirst($faker->word());

        return new Event\Code\TestMethod(
            $className,
            $methodName,
            \sprintf(
                '/%sTest.php',
                \ucfirst($faker->word()),
            ),
            __LINE__,
            new Event\Code\TestDox(
                $className,
                $methodName,
                $methodName,
            ),
            Metadata\MetadataCollection::fromArray([]),
            $testData,
        );
    }

    final protected static function telemetryInfoAt(Event\Telemetry\HRTime $time): Event\Telemetry\Info
    {
        $duration = Event\Telemetry\Duration::fromSecondsAndNanoseconds(
            0,
            0,
        );
        $memoryUsage = Event\Telemetry\MemoryUsage::fromBytes(0);

        return new Event\Telemetry\Info(
            new Event\Telemetry\Snapshot(
                $time,
                $memoryUsage,
                $memoryUsage,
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
            ),
            $duration,
            $memoryUsage,
            $duration,
            $memoryUsage,
        );
    }

    /**
     * @param resource $output
     */
    final protected static function receiptReporter($output): Reporter\ReceiptReporter
    {
        $workingDirectory = '/' . self::faker()->slug();

        return new Reporter\ReceiptReporter(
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
    }

    /**
     * @param resource $output
     */
    final protected static function assertOutputContainsLine(
        string $line,
        $output,
    ): void {
        self::assertIsResource($output);

        \rewind($output);

        $contents = \stream_get_contents($output);

        self::assertIsString($contents);
        $lines = \explode(
            \PHP_EOL,
            $contents,
        );

        self::assertContains($line, $lines);
    }

    final protected static function emptyTestResult(): TestRunner\TestResult\TestResult
    {
        return new TestRunner\TestResult\TestResult(
            0,
            0,
            0,
            [],
            [],
            [],
            [],
            [],
            [],
            [],
            [],
            [],
            [],
            [],
            [],
            [],
            [],
            [],
            [],
            [],
            [],
            0,
        );
    }
}
