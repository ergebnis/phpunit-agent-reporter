--TEST--
Extension prints the same output as phpunit/phpunit with compact output enabled
--SKIPIF--
<?php

declare(strict_types=1);

use PHPUnit\Runner;

require_once __DIR__ . '/../../../../vendor/autoload.php';

/**
 * phpunit/phpunit indents the body of a record and prints paths relative to the working directory only since 13.5.0.
 *
 * @see https://github.com/sebastianbergmann/phpunit/blob/13.5.2/src/TextUI/Output/Compact/Renderer.php
 */
if (\version_compare(Runner\Version::id(), '13.5.0', '<')) {
    echo 'skip: phpunit/phpunit prints compact output with indented records and relative paths only since 13.5.0';
}
--ENV--
AI_AGENT=1
--FILE--
<?php

declare(strict_types=1);

$phpunit = __DIR__ . '/../../../../vendor/bin/phpunit';

$directories = \glob(__DIR__ . '/../WithAiAgent/*', \GLOB_ONLYDIR);

if (!\is_array($directories)) {
    exit(1);
}

foreach ($directories as $directory) {
    /**
     * phpunit/phpunit prints output printed by tests itself whenever its compact output is not enabled, so the extension cannot indent it.
     *
     * @see https://github.com/sebastianbergmann/phpunit/blob/13.5.2/src/TextUI/Output/Facade.php
     */
    if ('Output' === \basename($directory)) {
        continue;
    }

    $command = \sprintf(
        '%s %s --configuration=%s',
        \escapeshellarg(\PHP_BINARY),
        \escapeshellarg($phpunit),
        \escapeshellarg($directory . '/phpunit.xml'),
    );

    $testFile = \file_get_contents($directory . '/test.phpt');

    if (
        \is_string($testFile)
        && 1 === \preg_match('/--filter=(\w+)/', $testFile, $matches)
    ) {
        $command .= ' ' . \escapeshellarg('--filter=' . $matches[1]);
    }

    $output = \shell_exec($command . ' 2>&1');
    $compactOutput = \shell_exec($command . ' --compact 2>&1');

    /**
     * The receipts of two test runs differ in the times, the duration, and the --compact option.
     *
     * @see https://github.com/sebastianbergmann/phpunit/blob/13.5.6/src/TextUI/Output/Compact/ReceiptPrinter.php
     */
    $patterns = [
        '/^(Started|Ended): \S+/m',
        '/^Duration: \S+ seconds$/m',
        '/^(Arguments: .*) --compact$/m',
    ];

    $replacements = [
        '$1: %s',
        'Duration: %s seconds',
        '$1',
    ];

    if (\is_string($output)) {
        $output = \preg_replace(
            $patterns,
            $replacements,
            $output,
        );
    }

    if (\is_string($compactOutput)) {
        $compactOutput = \preg_replace(
            $patterns,
            $replacements,
            $compactOutput,
        );
    }

    $result = 'identical';

    if ($output !== $compactOutput) {
        $result = \sprintf(
            "different\n\nwith extension:\n\n%s\n\nwith --compact:\n\n%s",
            $output,
            $compactOutput,
        );
    }

    echo \sprintf(
        '%s: %s',
        \basename($directory),
        $result,
    ) . \PHP_EOL;
}
--EXPECT--
Error: identical
Failure: identical
Issues: identical
IssuesWithDetails: identical
NoTestsExecuted: identical
PhpunitNotice: identical
Risky: identical
SetUpBeforeClassError: identical
SetUpBeforeClassFailure: identical
SkippedAndIncomplete: identical
SkippedAndIncompleteWithDetails: identical
Success: identical
TearDownAfterClassFailure: identical
