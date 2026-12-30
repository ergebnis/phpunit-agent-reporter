--TEST--
Extension prints failure when an assertion fails in setUpBeforeClass()
--ENV--
AI_AGENT=1
--FILE--
<?php

declare(strict_types=1);

use PHPUnit\TextUI;

$_SERVER['argv'][] = '--configuration=test/EndToEnd/PHPUnit13/WithAiAgent/SetUpBeforeClassFailure/phpunit.xml';

require_once __DIR__ . '/../../../../../vendor/autoload.php';

$application = new TextUI\Application();

$application->run($_SERVER['argv']);
--EXPECTF--
PHPUnit %s by Sebastian Bergmann and contributors.

Runtime:       PHP %s
Configuration: %s/test/EndToEnd/PHPUnit13/WithAiAgent/SetUpBeforeClassFailure/phpunit.xml


--- FAILURE: Ergebnis\PHPUnit\AgentReporter\Test\EndToEnd\PHPUnit13\WithAiAgent\SetUpBeforeClassFailure\ExampleTest
  Failed asserting that false is true.

  test/EndToEnd/PHPUnit13/WithAiAgent/SetUpBeforeClassFailure/ExampleTest.php:22

FAILURES (1 test, 0 assertions, 1 failure)

--- RECEIPT
Arguments: --configuration=test/EndToEnd/PHPUnit13/WithAiAgent/SetUpBeforeClassFailure/phpunit.xml
Working directory: %s
Configuration: test/EndToEnd/PHPUnit13/WithAiAgent/SetUpBeforeClassFailure/phpunit.xml (SHA-256: %s)
Bootstrap: test/EndToEnd/PHPUnit13/WithAiAgent/SetUpBeforeClassFailure/../../../../../vendor/autoload.php
Extensions: Ergebnis\PHPUnit\AgentReporter\Extension
Started: %s
Ended: %s (completed)
Duration: %s seconds
Shell exit code: 1
Tests: 1 run, 0 assertions, 1 failed
