--TEST--
Extension prints errors as they happen and summary line when tests error
--ENV--
AI_AGENT=1
--FILE--
<?php

declare(strict_types=1);

use PHPUnit\TextUI;

$_SERVER['argv'][] = '--configuration=test/EndToEnd/PHPUnit11/WithAiAgent/Error/phpunit.xml';

require_once __DIR__ . '/../../../../../vendor/autoload.php';

$application = new TextUI\Application();

$application->run($_SERVER['argv']);
--EXPECTF--
PHPUnit %s by Sebastian Bergmann and contributors.

Runtime:       PHP %s
Configuration: %s/test/EndToEnd/PHPUnit11/WithAiAgent/Error/phpunit.xml


--- ERROR: Ergebnis\PHPUnit\AgentReporter\Test\EndToEnd\PHPUnit11\WithAiAgent\Error\ExampleTest::testErroring
  RuntimeException: Something went wrong.

  test/EndToEnd/PHPUnit11/WithAiAgent/Error/ExampleTest.php:27
  Caused by
  LogicException: Something else went wrong before.

  test/EndToEnd/PHPUnit11/WithAiAgent/Error/ExampleTest.php:30

ERRORS (2 tests, 1 assertion, 1 error)

--- RECEIPT
Arguments: --configuration=test/EndToEnd/PHPUnit11/WithAiAgent/Error/phpunit.xml
Working directory: %s
Configuration: test/EndToEnd/PHPUnit11/WithAiAgent/Error/phpunit.xml (SHA-256: %s)
Bootstrap: test/EndToEnd/PHPUnit11/WithAiAgent/Error/../../../../../vendor/autoload.php
Extensions: Ergebnis\PHPUnit\AgentReporter\Extension
Started: %s
Ended: %s (completed)
Duration: %s seconds
Shell exit code: 2
Tests: 2 run, 1 assertion, 1 errored
