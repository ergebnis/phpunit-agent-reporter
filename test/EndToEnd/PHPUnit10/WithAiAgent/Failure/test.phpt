--TEST--
Extension outputs JSON with result failure when tests fail
--ENV--
AI_AGENT=1
--FILE--
<?php

declare(strict_types=1);

use PHPUnit\TextUI;

$_SERVER['argv'][] = '--configuration=test/EndToEnd/PHPUnit10/WithAiAgent/Failure/phpunit.xml';

require_once __DIR__ . '/../../../../../vendor/autoload.php';

$application = new TextUI\Application();

$application->run($_SERVER['argv']);
--EXPECTF--
{
    "result": "failure",
    "summary": {
        "assertions": 3,
        "deprecations": 0,
        "errors": 0,
        "failures": 2,
        "incomplete": 0,
        "notices": 0,
        "phpunitDeprecations": 0,
        "phpunitNotices": 0,
        "phpunitWarnings": 0,
        "risky": 0,
        "skipped": 0,
        "tests": 3,
        "warnings": 0
    },
    "details": {
        "failures": [
            {
                "file": "%s/test/EndToEnd/PHPUnit10/WithAiAgent/Failure/ExampleTest.php",
                "line": %d,
                "message": "Failed asserting that false is true.",
                "test": "Ergebnis\\PHPUnit\\AgentReporter\\Test\\EndToEnd\\PHPUnit10\\WithAiAgent\\Failure\\ExampleTest::testFailing"
            },
            {
                "actual": "'bar'",
                "diff": "\n--- Expected\n+++ Actual\n@@ @@\n-'foo'\n+'bar'\n",
                "expected": "'foo'",
                "file": "%s/test/EndToEnd/PHPUnit10/WithAiAgent/Failure/ExampleTest.php",
                "line": %d,
                "message": "Failed asserting that two strings are identical.",
                "test": "Ergebnis\\PHPUnit\\AgentReporter\\Test\\EndToEnd\\PHPUnit10\\WithAiAgent\\Failure\\ExampleTest::testFailingStringComparison"
            }
        ]
    }
}
