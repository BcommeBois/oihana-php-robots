# Oihana PHP Robots library - Change Log

All notable changes to this project will be documented in this file.

This project adheres to [Keep a Changelog](https://keepachangelog.com/en/1.0.0/)  
and follows [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [Unreleased]

### Added

- `oihana\robots\helpers`: read the groups of an existing `robots.txt` text and change them, every other byte of the file kept as it was — comments, blank lines, order, line endings (`\n` or `\r\n`), a last line with or without its ending. Lines are inserted into or removed from the text as read, never written out of a parsed model. A group follows RFC 9309: `User-agent` lines that follow one another, then `Allow`, `Disallow` and `Crawl-delay`; it is named by its place in the list `robotsGroups()` gives. What is not there is refused with an `InvalidArgumentException`, never written or removed in silence.
  - Reading: `robotsGroups()`, and `robotsGroupsFor()` — the groups a robot follows, its own or else every `*` group, compared without regard to case.
  - Adding: `robotsAddGroup()`, at the end, after a blank line.
  - Changing: `robotsAddRules()` (after the group's last rule, a rule it has not written again), `robotsRemoveRule()`, `robotsSetCrawlDelay()` (the value replaced, the field as written and a trailing comment kept; added after the `User-agent` lines when missing) and `robotsRemoveCrawlDelay()`.
  - Removing: `robotsRemoveGroups()`, one or several groups in one call, from one reading — removing them one by one with the places read first would reach the wrong group from the second call on. A comment right above a group stays.
  - One robot's group, the trap included: a robot that has a group of its own ignores every `*` group, so their rules have to be copied into it, every `*` group's, a plugin's too. `robotsStarRules()` gives every rule of every `*` group, each once; `robotsMissingStarRules()` those a robot's own groups do not carry; `robotsChangePlan()` works out the new text before anything is written — a new group with every `*` rule first, or an existing one completed with the `*` rules it lacks, then the rules asked for, each once, its `Crawl-delay` kept unless one is given — and refuses `*` and a robot whose every group is shared.
  - Matching: `robotsRuleMatches()`, whether a rule reaches an address as RFC 9309 compares them (`*` any run of characters, `$` the end, every other character itself, `?` included); `robotsPatternQueryName()`, the parameter a pattern reaches right after the `?` — `/*?session=` does not reach `?page=2&session=3`.
  - The pieces: `robotsLines()`, `robotsField()`, `robotsRuleLine()`, `robotsCrawlDelayLine()`, `robotsCrawlDelayLines()`, `robotsInsertLines()`, `robotsRemoveLines()`.
- `.gitignore`: `.phpunit.cache`, `.phpunit.result.cache` and `/build/`.

### Changed

- Tests: the `phpunit/phpunit` dev dependency moves from `^12` to `^13` (13.4.8 installed), and `phpunit.xml` to the 13.4 schema. Two settings follow, as in `oihana/php-core`: `cacheResult`, deprecated, becomes `recordTestRunHistory="false"`, and `executionOrder="depends,defects"` becomes `resolveDependencies="true"` — ordering by defects needs the history that `false` turns off, so it never did anything here. The 107 tests stay green, with no deprecation. PHPUnit 13 requires PHP ≥ 8.4, already the library's minimum.
- Dependencies: replaced `oihana/php-system` with the focused `oihana/php-init` package (the only `php-system` namespace `php-robots` consumes is `oihana\init` — `initConfig`, `initDefaultTimezone`, `initErrors`, `initMemoryLimit`). Added `minimum-stability: dev` + `prefer-stable: true` so the split packages pulled transitively through `oihana/php-commands` resolve cleanly now that they carry stable tags. No code or public-API change.

## [1.0.1] - 2026-03-30

### Added
- `oihana/php-exceptions` dependency for typed exception handling.

### Changed
- Refactored the `RobotsAction`, `RobotsConfig` and `RobotsDefinition` enums onto the focused `oihana/php-enums` and `oihana/php-reflect` libraries.
- `RobotsCommand`: the requested action is now validated through `assertActions()`, alongside several internal refactors and simplifications of the command.
- Stopped tracking `composer.lock` in git (now ignored and rebuilt from `composer.json`); `.gitignore` updated accordingly.

### Fixed
- Corrected the `composer.json` dependency declarations.

---

## [1.0.0] - 2025-08-12

### Added
- Initial release of the Oihana PHP Robots library.
- Symfony Console command `command:robots` to manage a project's `robots.txt` file.
  - Actions:
    - `create`: generate a robots.txt file.
    - `remove`: delete a robots.txt file.
  - Options:
    - `--path`, `-p`: path to the `robots.txt` file.
    - `--content`: inline content to use when creating the file.
    - `--clear`, `-c`: clear the console before running (global option).
- Config-driven defaults via `config/config.toml` under the `[robots]` section (e.g., `path`, `overwrite`, `permissions`, `owner`, `group`, `content`).
- Programmatic API:
  - `RobotsCommand` for DI/container registration and execution.
  - `RobotsTrait` with methods: `createRobots()`, `deleteRobots()`, `initializeRobotsOptions()`.
  - `RobotsOptions` value object (`append`, `force`, `lock`, `overwrite`, `permissions`, `path`, `owner`, `group`, `content`) with helper `getFilePath()`.
  - `RobotsAction` enum with `create` and `remove` values.
- Composer scripts for quick usage: `composer robots` (alias to run `command:robots`), `composer console`, and `composer test`.
- Requires PHP 8.4+ and is licensed under MPL-2.0.
- Unit test scaffolding with PHPUnit 12 and vfsStream.


