--TEST--
Extension counts deprecations, notices, and warnings without details when details are not displayed
--ENV--
AI_AGENT=1
--FILE--
<?php

declare(strict_types=1);

use PHPUnit\TextUI;

$_SERVER['argv'][] = '--configuration=test/EndToEnd/PHPUnit11/WithAiAgent/Issues/phpunit.xml';

require_once __DIR__ . '/../../../../../vendor/autoload.php';

$application = new TextUI\Application();

$application->run($_SERVER['argv']);
--EXPECTF--
PHPUnit %s by Sebastian Bergmann and contributors.

Runtime:       PHP %s
Configuration: %s/test/EndToEnd/PHPUnit11/WithAiAgent/Issues/phpunit.xml

OK (3 tests, 3 assertions, 1 deprecation, 1 warning, 1 notice)

--- RECEIPT
Arguments: --configuration=test/EndToEnd/PHPUnit11/WithAiAgent/Issues/phpunit.xml
Working directory: %s
Configuration: test/EndToEnd/PHPUnit11/WithAiAgent/Issues/phpunit.xml (SHA-256: %s)
Bootstrap: test/EndToEnd/PHPUnit11/WithAiAgent/Issues/../../../../../vendor/autoload.php
Extensions: Ergebnis\PHPUnit\AgentReporter\Extension
Started: %s
Ended: %s (completed)
Duration: %s seconds
Shell exit code: 0
Tests: 3 run, 3 assertions
Issues triggered by tests: 1 deprecation, 1 notice, 1 warning
