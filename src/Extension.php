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

namespace Ergebnis\PHPUnit\AgentReporter;

use Ergebnis\AgentDetector;
use PHPUnit\Event;
use PHPUnit\Runner;
use PHPUnit\TextUI;

final class Extension implements Runner\Extension\Extension
{
    public function bootstrap(
        TextUI\Configuration\Configuration $configuration,
        Runner\Extension\Facade $facade,
        Runner\Extension\ParameterCollection $parameters,
    ): void {
        if (\class_exists(AgentDetector\EnvironmentDetector::class)) {
            $detector = new AgentDetector\EnvironmentDetector();
        } else {
            $detector = new AgentDetector\Detector();
        }

        if (!$detector->isAgentPresent()) {
            return;
        }

        /**
         * infection/infection sets this environment variable for every process that runs tests against a mutant, and
         * decides whether a mutant escaped by matching the default output of phpunit/phpunit.
         *
         * @see https://github.com/infection/infection/blob/0.27.11/src/Process/Runner/ParallelProcessRunner.php
         */
        if (\getenv('INFECTION') !== false) {
            return;
        }

        /**
         * @see https://github.com/sebastianbergmann/phpunit/pull/6597
         * @see https://github.com/sebastianbergmann/phpunit/blob/13.2.0/src/TextUI/Configuration/Configuration.php
         */
        if (
            \method_exists($configuration, 'outputIsCompact')
            && true === $configuration->outputIsCompact()
        ) {
            return;
        }

        $target = 'php://stdout';

        if ($configuration->outputToStandardErrorStream()) {
            $target = 'php://stderr';
        }

        $output = \fopen(
            $target,
            'wb',
        );

        if (!\is_resource($output)) {
            return;
        }

        /**
         * @see https://github.com/sebastianbergmann/phpunit/blob/13.4.0/src/TextUI/Application.php
         */
        $facade->replaceProgressOutput();
        $facade->replaceResultOutput();

        $printer = new Output\Printer($output);
        $workingDirectory = \getcwd();

        if (!\is_string($workingDirectory)) {
            $workingDirectory = '';
        }

        $compactRenderer = new Output\CompactRenderer(
            new Output\Sanitizer(),
            $workingDirectory,
        );
        $eventRenderer = new Reporter\EventRenderer($compactRenderer);

        $progressReporter = new Reporter\ProgressReporter(
            $printer,
            $compactRenderer,
            $eventRenderer,
            !$configuration->disallowTestOutput(),
        );

        $displayDetailsOnAllIssues = $configuration->displayDetailsOnAllIssues();

        $displayDetailsOnPhpunitNotices = $displayDetailsOnAllIssues;

        /**
         * @see https://github.com/sebastianbergmann/phpunit/blob/12.1.0/src/TextUI/Configuration/Configuration.php
         */
        if (
            \method_exists($configuration, 'displayDetailsOnPhpunitNotices')
            && true === $configuration->displayDetailsOnPhpunitNotices()
        ) {
            $displayDetailsOnPhpunitNotices = true;
        }

        $resultReporter = new Reporter\ResultReporter(
            $printer,
            $compactRenderer,
            $eventRenderer,
            $displayDetailsOnAllIssues || $configuration->displayDetailsOnIncompleteTests(),
            $displayDetailsOnAllIssues || $configuration->displayDetailsOnSkippedTests(),
            $displayDetailsOnAllIssues || $configuration->displayDetailsOnTestsThatTriggerDeprecations(),
            $displayDetailsOnAllIssues || $configuration->displayDetailsOnTestsThatTriggerErrors(),
            $displayDetailsOnAllIssues || $configuration->displayDetailsOnTestsThatTriggerNotices(),
            $displayDetailsOnAllIssues || $configuration->displayDetailsOnTestsThatTriggerWarnings(),
            $displayDetailsOnAllIssues || $configuration->displayDetailsOnPhpunitDeprecations(),
            $displayDetailsOnPhpunitNotices,
        );

        $receiptReporter = new Reporter\ReceiptReporter(
            $printer,
            $compactRenderer,
            self::phar(),
            self::checksum(self::phar()),
            self::arguments(),
            $workingDirectory,
            self::configurationFile($configuration),
            self::checksum(self::configurationFile($configuration)),
            self::bootstrapScripts($configuration),
            self::extensionClasses($configuration),
            self::extensionPhars($configuration),
            self::stopOnSettings($configuration),
        );

        $facade->registerSubscribers(
            new Subscriber\Application\ApplicationStartedSubscriber($receiptReporter),
            new Subscriber\Test\TestPreparationStartedSubscriber($progressReporter),
            new Subscriber\Test\TestErroredSubscriber($progressReporter),
            new Subscriber\Test\TestFailedSubscriber($progressReporter),
            new Subscriber\Test\TestPrintedUnexpectedOutputSubscriber($progressReporter),
            new Subscriber\Test\BeforeFirstTestMethodErroredSubscriber($progressReporter),
            new Subscriber\Test\AfterLastTestMethodErroredSubscriber($progressReporter),
            new Subscriber\TestRunner\TestRunnerExecutionStartedSubscriber($receiptReporter),
            new Subscriber\TestRunner\TestRunnerExecutionAbortedSubscriber($receiptReporter),
            new Subscriber\TestRunner\TestRunnerExecutionFinishedSubscriber(
                $progressReporter,
                $receiptReporter,
            ),
            new Subscriber\Application\ApplicationFinishedSubscriber(
                $resultReporter,
                $receiptReporter,
            ),
        );

        /**
         * @see https://github.com/sebastianbergmann/phpunit/blob/12.2.0/src/Event/Events/Test/HookMethod/BeforeFirstTestMethodFailed.php
         */
        if (\interface_exists(Event\Test\BeforeFirstTestMethodFailedSubscriber::class)) {
            $facade->registerSubscribers(
                new Subscriber\Test\BeforeFirstTestMethodFailedSubscriber($progressReporter),
                new Subscriber\Test\AfterLastTestMethodFailedSubscriber($progressReporter),
            );
        }
    }

    /**
     * @see https://github.com/sebastianbergmann/phpunit/blob/13.5.6/src/TextUI/Application.php
     */
    private static function phar(): ?string
    {
        if (!\defined('__PHPUNIT_PHAR__')) {
            return null;
        }

        $phar = \constant('__PHPUNIT_PHAR__');

        if (
            !\is_string($phar)
            || '' === $phar
        ) {
            return null;
        }

        return $phar;
    }

    private static function checksum(?string $file): ?string
    {
        if (
            null === $file
            || !\is_file($file)
        ) {
            return null;
        }

        $checksum = \hash_file(
            'sha256',
            $file,
        );

        if (!\is_string($checksum)) {
            return null;
        }

        return $checksum;
    }

    /**
     * @return list<string>
     */
    private static function arguments(): array
    {
        if (
            !isset($_SERVER['argv'])
            || !\is_array($_SERVER['argv'])
        ) {
            return [];
        }

        return \array_values(\array_filter(
            $_SERVER['argv'],
            \is_string(...),
        ));
    }

    private static function configurationFile(TextUI\Configuration\Configuration $configuration): ?string
    {
        if (!$configuration->hasConfigurationFile()) {
            return null;
        }

        return $configuration->configurationFile();
    }

    /**
     * @see https://github.com/sebastianbergmann/phpunit/blob/13.5.6/src/TextUI/Configuration/BootstrapLoader.php
     *
     * @return list<string>
     */
    private static function bootstrapScripts(TextUI\Configuration\Configuration $configuration): array
    {
        if (!$configuration->hasBootstrap()) {
            return [];
        }

        $bootstrapScripts = [
            $configuration->bootstrap(),
        ];

        $bootstrapForTestSuites = self::arrayFromConfiguration(
            $configuration,
            'bootstrapForTestSuite',
        );
        $includeTestSuites = self::arrayFromConfiguration(
            $configuration,
            'includeTestSuites',
        );
        $excludeTestSuites = self::arrayFromConfiguration(
            $configuration,
            'excludeTestSuites',
        );

        foreach ($bootstrapForTestSuites as $testSuiteName => $bootstrapForTestSuite) {
            if (!\is_string($bootstrapForTestSuite)) {
                continue;
            }

            if (
                [] !== $includeTestSuites
                && !\in_array($testSuiteName, $includeTestSuites, true)
            ) {
                continue;
            }

            if (
                [] !== $excludeTestSuites
                && \in_array($testSuiteName, $excludeTestSuites, true)
            ) {
                continue;
            }

            $bootstrapScripts[] = $bootstrapForTestSuite;
        }

        return $bootstrapScripts;
    }

    /**
     * @return array<array-key, mixed>
     */
    private static function arrayFromConfiguration(
        TextUI\Configuration\Configuration $configuration,
        string $methodName,
    ): array {
        if (!\method_exists($configuration, $methodName)) {
            return [];
        }

        $values = $configuration->{$methodName}();

        if (!\is_array($values)) {
            return [];
        }

        return $values;
    }

    /**
     * @return list<string>
     */
    private static function extensionClasses(TextUI\Configuration\Configuration $configuration): array
    {
        if ($configuration->noExtensions()) {
            return [];
        }

        return \array_values(\array_map(static function (array $extensionBootstrapper): string {
            return $extensionBootstrapper['className'];
        }, $configuration->extensionBootstrappers()));
    }

    /**
     * @see https://github.com/sebastianbergmann/phpunit/blob/13.5.6/src/Runner/Extension/PharLoader.php
     *
     * @return list<string>
     */
    private static function extensionPhars(TextUI\Configuration\Configuration $configuration): array
    {
        if (
            $configuration->noExtensions()
            || !$configuration->hasPharExtensionDirectory()
        ) {
            return [];
        }

        $directory = $configuration->pharExtensionDirectory();

        if (!\is_dir($directory)) {
            return [];
        }

        $extensionPhars = [];

        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(
            $directory,
            \FilesystemIterator::SKIP_DOTS,
        ));

        foreach ($files as $file) {
            if (
                !$file instanceof \SplFileInfo
                || !$file->isFile()
                || 'phar' !== $file->getExtension()
            ) {
                continue;
            }

            $extensionPhars[] = $file->getPathname();
        }

        \sort($extensionPhars);

        return $extensionPhars;
    }

    /**
     * @return array<string, bool|int>
     */
    private static function stopOnSettings(TextUI\Configuration\Configuration $configuration): array
    {
        $stopOnSettings = [];

        foreach (\get_class_methods($configuration) as $methodName) {
            if (!\str_starts_with($methodName, 'stopOn')) {
                continue;
            }

            $value = $configuration->{$methodName}();

            if (
                \is_bool($value)
                || \is_int($value)
            ) {
                $stopOnSettings[$methodName] = $value;
            }
        }

        return $stopOnSettings;
    }
}
