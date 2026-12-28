--TEST--
Extension prints skipped and incomplete tests when details are displayed
--ENV--
AI_AGENT=1
--FILE--
<?php

declare(strict_types=1);

use PHPUnit\TextUI;

$_SERVER['argv'][] = '--configuration=test/EndToEnd/PHPUnit10/WithAiAgent/SkippedAndIncompleteWithDetails/phpunit.xml';

require_once __DIR__ . '/../../../../../vendor/autoload.php';

$application = new TextUI\Application();

$application->run($_SERVER['argv']);
--EXPECTF--
PHPUnit %s by Sebastian Bergmann and contributors.

Runtime:       PHP %s
Configuration: %s/test/EndToEnd/PHPUnit10/WithAiAgent/SkippedAndIncompleteWithDetails/phpunit.xml

OK (2 tests, 0 assertions, 1 skipped, 1 incomplete)

--- INCOMPLETE: Ergebnis\PHPUnit\AgentReporter\Test\EndToEnd\PHPUnit10\WithAiAgent\SkippedAndIncompleteWithDetails\ExampleTest::testIncomplete
  Not yet implemented.

--- SKIPPED: Ergebnis\PHPUnit\AgentReporter\Test\EndToEnd\PHPUnit10\WithAiAgent\SkippedAndIncompleteWithDetails\ExampleTest::testSkipped
  Skipped for demonstration purposes.

--- RECEIPT
Arguments: --configuration=test/EndToEnd/PHPUnit10/WithAiAgent/SkippedAndIncompleteWithDetails/phpunit.xml
Working directory: %s
Configuration: test/EndToEnd/PHPUnit10/WithAiAgent/SkippedAndIncompleteWithDetails/phpunit.xml (SHA-256: %s)
Bootstrap: test/EndToEnd/PHPUnit10/WithAiAgent/SkippedAndIncompleteWithDetails/../../../../../vendor/autoload.php
Extensions: Ergebnis\PHPUnit\AgentReporter\Extension
Started: %s
Ended: %s (completed)
Duration: %s seconds
Shell exit code: 0
Tests: 2 run, 0 assertions, 1 skipped, 1 incomplete
