--TEST--
Extension prints failures as they happen and summary line when tests fail
--ENV--
AI_AGENT=1
--FILE--
<?php

declare(strict_types=1);

use PHPUnit\TextUI;

$_SERVER['argv'][] = '--configuration=test/EndToEnd/PHPUnit13/WithAiAgent/Failure/phpunit.xml';

require_once __DIR__ . '/../../../../../vendor/autoload.php';

$application = new TextUI\Application();

$application->run($_SERVER['argv']);
--EXPECTF--
PHPUnit %s by Sebastian Bergmann and contributors.

Runtime:       PHP %s
Configuration: %s/test/EndToEnd/PHPUnit13/WithAiAgent/Failure/phpunit.xml


--- FAILURE: Ergebnis\PHPUnit\AgentReporter\Test\EndToEnd\PHPUnit13\WithAiAgent\Failure\ExampleTest::testFailing
  Failed asserting that false is true.

  test/EndToEnd/PHPUnit13/WithAiAgent/Failure/ExampleTest.php:27

--- FAILURE: Ergebnis\PHPUnit\AgentReporter\Test\EndToEnd\PHPUnit13\WithAiAgent\Failure\ExampleTest::testFailingStringComparison
  Failed asserting that two strings are identical.
  --- Expected
  +++ Actual
  @@ @@
  -'foo'
  +'bar'

  test/EndToEnd/PHPUnit13/WithAiAgent/Failure/ExampleTest.php:35

FAILURES (3 tests, 3 assertions, 2 failures)

--- RECEIPT
Arguments: --configuration=test/EndToEnd/PHPUnit13/WithAiAgent/Failure/phpunit.xml
Working directory: %s
Configuration: test/EndToEnd/PHPUnit13/WithAiAgent/Failure/phpunit.xml (SHA-256: %s)
Bootstrap: test/EndToEnd/PHPUnit13/WithAiAgent/Failure/../../../../../vendor/autoload.php
Extensions: Ergebnis\PHPUnit\AgentReporter\Extension
Started: %s
Ended: %s (completed)
Duration: %s seconds
Shell exit code: 1
Tests: 3 run, 3 assertions, 2 failed
