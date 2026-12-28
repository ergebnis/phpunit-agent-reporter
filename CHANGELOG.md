# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## Unreleased

For a full diff see [`1.8.1...main`][1.8.1...main].

### Added

- Added a receipt matching the receipt of `phpunit/phpunit:^13.5.0` ([#225]), by [@localheinz]

### Changed

- Rendered output matching the compact output of `phpunit/phpunit:^13.5.0` instead of JSON ([#149]), by [@localheinz]

## [`1.8.1`][1.8.1]

For a full diff see [`1.8.0...1.8.1`][1.8.0...1.8.1].

### Fixed

- Reported failed assertions in `setUpBeforeClass()` and `tearDownAfterClass()` when using `phpunit/phpunit:^12.2.0` or later ([#227]), by [@localheinz]

## [`1.8.0`][1.8.0]

For a full diff see [`1.7.0...1.8.0`][1.7.0...1.8.0].

### Added

- Added support for `ergebnis/agent-detector:^3.0.0` ([#194]), by [@localheinz]

## [`1.7.0`][1.7.0]

For a full diff see [`1.6.0...1.7.0`][1.6.0...1.7.0].

### Changed

- Allowed installation on PHP 8.7 ([#187]), by [@localheinz]

## [`1.6.0`][1.6.0]

For a full diff see [`1.5.0...1.6.0`][1.5.0...1.6.0].

### Added

- Added support for PHP 8.6 ([#180]), by [@localheinz]

## [`1.5.0`][1.5.0]

For a full diff see [`1.4.0...1.5.0`][1.4.0...1.5.0].

### Changed

- Required `ergebnis/agent-detector:^2.0.0` ([#186]), by [@localheinz]

## [`1.4.0`][1.4.0]

For a full diff see [`1.3.0...1.4.0`][1.3.0...1.4.0].

### Added

- Allowed installation of `ergebnis/agent-detector:^2.0.0` ([#163], [#181]), by [@localheinz]

## [`1.3.0`][1.3.0]

For a full diff see [`1.2.2...1.3.0`][1.2.2...1.3.0].

### Changed

- Required `phpunit/phpunit:^10.5.62 || ^11.5.50 || ^12.5.8 || ^13.0.0`, versions not affected by security advisories ([#144]), by [@localheinz]

## [`1.2.2`][1.2.2]

For a full diff see [`1.2.1...1.2.2`][1.2.1...1.2.2].

### Fixed

- Stopped replacing the default output when `infection/infection` runs tests against a mutant ([#143]), by [@localheinz]

## [`1.2.1`][1.2.1]

For a full diff see [`1.2.0...1.2.1`][1.2.0...1.2.1].

### Fixed

- Stopped excluding `schema/agent-report-schema.json` from the distributable archive ([#142]), by [@localheinz]

## [`1.2.0`][1.2.0]

For a full diff see [`1.1.0...1.2.0`][1.1.0...1.2.0].

### Changed

- Allowed installation on PHP 8.6 ([#123]), by [@localheinz]

## [`1.1.0`][1.1.0]

For a full diff see [`1.0.0...1.1.0`][1.0.0...1.1.0].

### Added

- Added `phpunitDeprecations`, `phpunitNotices`, and `phpunitWarnings` categories reporting deprecations, notices, and warnings triggered by `phpunit/phpunit` itself ([#69]), by [@localheinz]

## [`1.0.0`][1.0.0]

For a full diff see [`0.3.0...1.0.0`][0.3.0...1.0.0].

### Changed

- Adjusted `Reporter\JsonReporter` to always include deprecation, incomplete test, notice, risky test, skipped test, and warning counts in the summary, and to report their details whenever they occur, regardless of `phpunit/phpunit` fail-on configuration ([#44]), by [@localheinz]

## [`0.3.0`][0.3.0]

For a full diff see [`0.2.0...0.3.0`][0.2.0...0.3.0].

### Changed

- Started using `ergebnis/agent-detector` to detect the presence of agents ([#11]), by [@localheinz]

## [`0.2.0`][0.2.0]

For a full diff see [`0.1.0...0.2.0`][0.1.0...0.2.0].

### Added

- Added total assertion count to report summary ([#4]), by [@localheinz]

## [`0.1.0`][0.1.0]

For a full diff see [`1902cc2...0.1.0`][1902cc2...0.1.0].

### Added

- Added `Agent\Detector` ([#1]), by [@localheinz]
- Added `Extension` ([#3]), by [@localheinz]

[0.1.0]: https://github.com/ergebnis/phpunit-agent-reporter/releases/tag/0.1.0
[0.2.0]: https://github.com/ergebnis/phpunit-agent-reporter/releases/tag/0.2.0
[0.3.0]: https://github.com/ergebnis/phpunit-agent-reporter/releases/tag/0.3.0
[1.0.0]: https://github.com/ergebnis/phpunit-agent-reporter/releases/tag/1.0.0
[1.1.0]: https://github.com/ergebnis/phpunit-agent-reporter/releases/tag/1.1.0

[0.1.0...0.2.0]: https://github.com/ergebnis/phpunit-agent-reporter/compare/0.1.0...0.2.0
[0.2.0...0.3.0]: https://github.com/ergebnis/phpunit-agent-reporter/compare/0.2.0...0.3.0
[0.3.0...1.0.0]: https://github.com/ergebnis/phpunit-agent-reporter/compare/0.3.0...1.0.0
[1.0.0...1.1.0]: https://github.com/ergebnis/phpunit-agent-reporter/compare/1.0.0...1.1.0
[1.1.0...1.2.0]: https://github.com/ergebnis/phpunit-agent-reporter/compare/1.1.0...1.2.0
[1.2.0]: https://github.com/ergebnis/phpunit-agent-reporter/releases/tag/1.2.0
[1.2.0...1.2.1]: https://github.com/ergebnis/phpunit-agent-reporter/compare/1.2.0...1.2.1
[1.2.1]: https://github.com/ergebnis/phpunit-agent-reporter/releases/tag/1.2.1
[1.2.1...1.2.2]: https://github.com/ergebnis/phpunit-agent-reporter/compare/1.2.1...1.2.2
[1.2.2]: https://github.com/ergebnis/phpunit-agent-reporter/releases/tag/1.2.2
[1.2.2...1.3.0]: https://github.com/ergebnis/phpunit-agent-reporter/compare/1.2.2...1.3.0
[1.3.0]: https://github.com/ergebnis/phpunit-agent-reporter/releases/tag/1.3.0
[1.4.0]: https://github.com/ergebnis/phpunit-agent-reporter/releases/tag/1.4.0
[1.3.0...1.4.0]: https://github.com/ergebnis/phpunit-agent-reporter/compare/1.3.0...1.4.0
[1.5.0]: https://github.com/ergebnis/phpunit-agent-reporter/releases/tag/1.5.0
[1.4.0...1.5.0]: https://github.com/ergebnis/phpunit-agent-reporter/compare/1.4.0...1.5.0
[1.5.0...1.6.0]: https://github.com/ergebnis/phpunit-agent-reporter/compare/1.5.0...1.6.0
[1.6.0]: https://github.com/ergebnis/phpunit-agent-reporter/releases/tag/1.6.0
[1.6.0...1.7.0]: https://github.com/ergebnis/phpunit-agent-reporter/compare/1.6.0...1.7.0
[1.7.0]: https://github.com/ergebnis/phpunit-agent-reporter/releases/tag/1.7.0
[1.7.0...1.8.0]: https://github.com/ergebnis/phpunit-agent-reporter/compare/1.7.0...1.8.0
[1.8.0]: https://github.com/ergebnis/phpunit-agent-reporter/releases/tag/1.8.0
[1.8.0...1.8.1]: https://github.com/ergebnis/phpunit-agent-reporter/compare/1.8.0...1.8.1
[1.8.1]: https://github.com/ergebnis/phpunit-agent-reporter/releases/tag/1.8.1
[1.8.1...main]: https://github.com/ergebnis/phpunit-agent-reporter/compare/1.8.1...main
[1902cc2...0.1.0]: https://github.com/ergebnis/phpunit-agent-reporter/compare/1902cc2...0.1.0

[#1]: https://github.com/ergebnis/phpunit-agent-reporter/pull/1
[#3]: https://github.com/ergebnis/phpunit-agent-reporter/pull/3
[#4]: https://github.com/ergebnis/phpunit-agent-reporter/pull/4
[#11]: https://github.com/ergebnis/phpunit-agent-reporter/pull/11
[#44]: https://github.com/ergebnis/phpunit-agent-reporter/pull/44
[#69]: https://github.com/ergebnis/phpunit-agent-reporter/pull/69
[#123]: https://github.com/ergebnis/phpunit-agent-reporter/pull/123
[#142]: https://github.com/ergebnis/phpunit-agent-reporter/pull/142
[#143]: https://github.com/ergebnis/phpunit-agent-reporter/pull/143
[#144]: https://github.com/ergebnis/phpunit-agent-reporter/pull/144
[#149]: https://github.com/ergebnis/phpunit-agent-reporter/pull/149
[#163]: https://github.com/ergebnis/phpunit-agent-reporter/pull/163
[#180]: https://github.com/ergebnis/phpunit-agent-reporter/pull/180
[#181]: https://github.com/ergebnis/phpunit-agent-reporter/pull/181
[#186]: https://github.com/ergebnis/phpunit-agent-reporter/pull/186
[#187]: https://github.com/ergebnis/phpunit-agent-reporter/pull/187
[#194]: https://github.com/ergebnis/phpunit-agent-reporter/pull/194
[#225]: https://github.com/ergebnis/phpunit-agent-reporter/pull/225
[#227]: https://github.com/ergebnis/phpunit-agent-reporter/pull/227

[@localheinz]: https://github.com/localheinz
