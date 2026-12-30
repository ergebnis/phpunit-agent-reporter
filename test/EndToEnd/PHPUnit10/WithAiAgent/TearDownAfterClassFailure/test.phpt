--TEST--
Extension outputs JSON with a failure when an assertion fails in tearDownAfterClass()
--ENV--
AI_AGENT=1
--FILE--
<?php

declare(strict_types=1);

use PHPUnit\TextUI;

$_SERVER['argv'][] = '--configuration=test/EndToEnd/PHPUnit10/WithAiAgent/TearDownAfterClassFailure/phpunit.xml';

require_once __DIR__ . '/../../../../../vendor/autoload.php';

$application = new TextUI\Application();

$application->run($_SERVER['argv']);
--EXPECTF--
{
    "result": "exception",
    "summary": {
        "assertions": 1,
        "deprecations": 0,
        "errors": 1,
        "failures": 0,
        "incomplete": 0,
        "notices": 0,
        "phpunitDeprecations": 0,
        "phpunitNotices": 0,
        "phpunitWarnings": 0,
        "risky": 0,
        "skipped": 0,
        "tests": 1,
        "warnings": 0
    },
    "details": {
        "errors": [
            {
                "file": "Ergebnis\\PHPUnit\\AgentReporter\\Test\\EndToEnd\\PHPUnit10\\WithAiAgent\\TearDownAfterClassFailure\\ExampleTest",
                "line": %d,
                "message": "Failed asserting that false is true.",
                "test": "Ergebnis\\PHPUnit\\AgentReporter\\Test\\EndToEnd\\PHPUnit10\\WithAiAgent\\TearDownAfterClassFailure\\ExampleTest::tearDownAfterClass"
            }
        ]
    }
}
