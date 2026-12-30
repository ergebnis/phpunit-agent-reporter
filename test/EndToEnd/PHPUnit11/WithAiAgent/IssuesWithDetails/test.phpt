--TEST--
Extension outputs JSON with deprecations, notices, and warnings when details are displayed
--ENV--
AI_AGENT=1
--FILE--
<?php

declare(strict_types=1);

use PHPUnit\TextUI;

$_SERVER['argv'][] = '--configuration=test/EndToEnd/PHPUnit11/WithAiAgent/IssuesWithDetails/phpunit.xml';

require_once __DIR__ . '/../../../../../vendor/autoload.php';

$application = new TextUI\Application();

$application->run($_SERVER['argv']);
--EXPECTF--
{
    "result": "success",
    "summary": {
        "assertions": 3,
        "deprecations": 1,
        "errors": 0,
        "failures": 0,
        "incomplete": 0,
        "notices": 1,
        "phpunitDeprecations": 0,
        "phpunitNotices": 0,
        "phpunitWarnings": 0,
        "risky": 0,
        "skipped": 0,
        "tests": 3,
        "warnings": 1
    },
    "details": {
        "deprecations": [
            {
                "file": "%s/test/EndToEnd/PHPUnit11/WithAiAgent/IssuesWithDetails/ExampleTest.php",
                "line": %d,
                "message": "Something is deprecated.",
                "triggeredBy": [
                    "Ergebnis\\PHPUnit\\AgentReporter\\Test\\EndToEnd\\PHPUnit11\\WithAiAgent\\IssuesWithDetails\\ExampleTest::testTriggeringDeprecation"
                ]
            }
        ],
        "notices": [
            {
                "file": "%s/test/EndToEnd/PHPUnit11/WithAiAgent/IssuesWithDetails/ExampleTest.php",
                "line": %d,
                "message": "Something is noteworthy.",
                "triggeredBy": [
                    "Ergebnis\\PHPUnit\\AgentReporter\\Test\\EndToEnd\\PHPUnit11\\WithAiAgent\\IssuesWithDetails\\ExampleTest::testTriggeringNotice"
                ]
            }
        ],
        "warnings": [
            {
                "file": "%s/test/EndToEnd/PHPUnit11/WithAiAgent/IssuesWithDetails/ExampleTest.php",
                "line": %d,
                "message": "Something is dangerous.",
                "triggeredBy": [
                    "Ergebnis\\PHPUnit\\AgentReporter\\Test\\EndToEnd\\PHPUnit11\\WithAiAgent\\IssuesWithDetails\\ExampleTest::testTriggeringWarning"
                ]
            }
        ]
    }
}
