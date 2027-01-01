<?php

declare(strict_types=1);

/**
 * Copyright (c) 2026-2027 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/phpunit-agent-reporter
 */

use ShipMonk\ComposerDependencyAnalyser;

$configuration = new ComposerDependencyAnalyser\Config\Configuration();

return $configuration
    // The classes are not available in all supported versions of phpunit/phpunit.
    ->ignoreUnknownClasses([
        'PHPUnit\Event\Test\AfterLastTestMethodFailed',
        'PHPUnit\Event\Test\BeforeFirstTestMethodFailed',
    ]);
