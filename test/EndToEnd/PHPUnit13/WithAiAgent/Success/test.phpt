--TEST--
Extension prints summary line when tests succeed
--ENV--
AI_AGENT=1
--FILE--
<?php

declare(strict_types=1);

use PHPUnit\TextUI;

$_SERVER['argv'][] = '--configuration=test/EndToEnd/PHPUnit13/WithAiAgent/Success/phpunit.xml';

require_once __DIR__ . '/../../../../../vendor/autoload.php';

$application = new TextUI\Application();

$application->run($_SERVER['argv']);
--EXPECTF--
PHPUnit %s by Sebastian Bergmann and contributors.

Runtime:       PHP %s
Configuration: %s/test/EndToEnd/PHPUnit13/WithAiAgent/Success/phpunit.xml

OK (2 tests, 2 assertions)

--- RECEIPT
Arguments: --configuration=test/EndToEnd/PHPUnit13/WithAiAgent/Success/phpunit.xml
Working directory: %s
Configuration: test/EndToEnd/PHPUnit13/WithAiAgent/Success/phpunit.xml (SHA-256: %s)
Bootstrap: test/EndToEnd/PHPUnit13/WithAiAgent/Success/../../../../../vendor/autoload.php
Extensions: Ergebnis\PHPUnit\AgentReporter\Extension
Started: %s
Ended: %s (completed)
Duration: %s seconds
Shell exit code: 0
Tests: 2 run, 2 assertions
