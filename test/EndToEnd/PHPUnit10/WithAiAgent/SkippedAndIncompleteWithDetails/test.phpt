--TEST--
Extension outputs JSON with skipped and incomplete tests when details are displayed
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
{
    "result": "success",
    "summary": {
        "assertions": 0,
        "deprecations": 0,
        "errors": 0,
        "failures": 0,
        "incomplete": 1,
        "notices": 0,
        "phpunitDeprecations": 0,
        "phpunitNotices": 0,
        "phpunitWarnings": 0,
        "risky": 0,
        "skipped": 1,
        "tests": 2,
        "warnings": 0
    },
    "details": {
        "incomplete": [
            {
                "file": "%s/test/EndToEnd/PHPUnit10/WithAiAgent/SkippedAndIncompleteWithDetails/ExampleTest.php",
                "line": %d,
                "message": "Not yet implemented.",
                "test": "Ergebnis\\PHPUnit\\AgentReporter\\Test\\EndToEnd\\PHPUnit10\\WithAiAgent\\SkippedAndIncompleteWithDetails\\ExampleTest::testIncomplete"
            }
        ],
        "skipped": [
            {
                "file": "%s/test/EndToEnd/PHPUnit10/WithAiAgent/SkippedAndIncompleteWithDetails/ExampleTest.php",
                "line": %d,
                "message": "Skipped for demonstration purposes.",
                "test": "Ergebnis\\PHPUnit\\AgentReporter\\Test\\EndToEnd\\PHPUnit10\\WithAiAgent\\SkippedAndIncompleteWithDetails\\ExampleTest::testSkipped"
            }
        ]
    }
}
