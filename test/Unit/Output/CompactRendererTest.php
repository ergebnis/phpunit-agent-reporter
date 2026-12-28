<?php

declare(strict_types=1);

/**
 * Copyright (c) 2026 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/phpunit-agent-reporter
 */

namespace Ergebnis\PHPUnit\AgentReporter\Test\Unit\Output;

use Ergebnis\PHPUnit\AgentReporter\Output;
use Ergebnis\PHPUnit\AgentReporter\Test;
use PHPUnit\Framework;

#[Framework\Attributes\CoversClass(Output\CompactRenderer::class)]
#[Framework\Attributes\UsesClass(Output\Sanitizer::class)]
final class CompactRendererTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testHeaderReturnsHeaderLine(): void
    {
        $faker = self::faker();

        $type = \mb_strtoupper($faker->word());
        $title = $faker->sentence();

        $renderer = new Output\CompactRenderer(
            new Output\Sanitizer(),
            '/' . $faker->slug(),
        );

        $header = $renderer->header(
            $type,
            $title,
        );

        self::assertSame(\PHP_EOL . '--- ' . $type . ': ' . $title . \PHP_EOL, $header);
    }

    public function testHeaderEscapesLineBreaksAndControlCharactersInTitle(): void
    {
        $faker = self::faker();

        $type = \mb_strtoupper($faker->word());

        $renderer = new Output\CompactRenderer(
            new Output\Sanitizer(),
            '/' . $faker->slug(),
        );

        $header = $renderer->header(
            $type,
            "foo\nbar\r\nbaz\rqux\e",
        );

        self::assertSame(\PHP_EOL . '--- ' . $type . ': foo\u{000A}bar\u{000D}\u{000A}baz\u{000D}qux\u{001B}' . \PHP_EOL, $header);
    }

    public function testHeaderWithoutTitleReturnsHeaderLine(): void
    {
        $faker = self::faker();

        $type = \mb_strtoupper($faker->word());

        $renderer = new Output\CompactRenderer(
            new Output\Sanitizer(),
            '/' . $faker->slug(),
        );

        self::assertSame(\PHP_EOL . '--- ' . $type . \PHP_EOL, $renderer->headerWithoutTitle($type));
    }

    public function testLocationReturnsPathRelativeToWorkingDirectoryAndLineWhenFileIsInsideWorkingDirectory(): void
    {
        $faker = self::faker();

        $workingDirectory = '/' . $faker->slug();
        $file = $faker->word() . '/' . $faker->word() . '.php';
        $line = $faker->numberBetween(1);

        $renderer = new Output\CompactRenderer(
            new Output\Sanitizer(),
            $workingDirectory,
        );

        self::assertSame($file . ':' . $line, $renderer->location(
            $workingDirectory . '/' . $file,
            $line,
        ));
    }

    public function testLocationReturnsPathRelativeToWorkingDirectoryAndLineWhenFileIsInsideWorkingDirectoryWithTrailingDirectorySeparator(): void
    {
        $faker = self::faker();

        $workingDirectory = '/' . $faker->slug() . '/';
        $file = $faker->word() . '.php';
        $line = $faker->numberBetween(1);

        $renderer = new Output\CompactRenderer(
            new Output\Sanitizer(),
            $workingDirectory,
        );

        self::assertSame($file . ':' . $line, $renderer->location(
            $workingDirectory . $file,
            $line,
        ));
    }

    public function testLocationReturnsPathRelativeToWorkingDirectoryAndLineWhenWorkingDirectoryAndFileContainMultibyteCharacters(): void
    {
        $faker = self::faker();

        $workingDirectory = '/' . $faker->word() . 'äöü';
        $file = 'äöü' . $faker->word() . '/' . $faker->word() . '.php';
        $line = $faker->numberBetween(1);

        $renderer = new Output\CompactRenderer(
            new Output\Sanitizer(),
            $workingDirectory,
        );

        self::assertSame($file . ':' . $line, $renderer->location(
            $workingDirectory . '/' . $file,
            $line,
        ));
    }

    public function testLocationReturnsPathAndLineWhenFileIsOutsideWorkingDirectory(): void
    {
        $faker = self::faker();

        $workingDirectory = '/' . $faker->slug();
        $file = $workingDirectory . '-' . $faker->word() . '/' . $faker->word() . '.php';
        $line = $faker->numberBetween(1);

        $renderer = new Output\CompactRenderer(
            new Output\Sanitizer(),
            $workingDirectory,
        );

        self::assertSame($file . ':' . $line, $renderer->location(
            $file,
            $line,
        ));
    }

    public function testLocationReturnsPathAndLineWhenWorkingDirectoryIsEmpty(): void
    {
        $faker = self::faker();

        $file = '/' . $faker->word() . '/' . $faker->word() . '.php';
        $line = $faker->numberBetween(1);

        $renderer = new Output\CompactRenderer(
            new Output\Sanitizer(),
            '',
        );

        self::assertSame($file . ':' . $line, $renderer->location(
            $file,
            $line,
        ));
    }

    public function testLabelledLineReturnsLabelAndValueFollowedByLineBreak(): void
    {
        $faker = self::faker();

        $label = \ucfirst($faker->word());
        $value = $faker->sentence();

        $renderer = new Output\CompactRenderer(
            new Output\Sanitizer(),
            '/' . $faker->slug(),
        );

        $labelledLine = $renderer->labelledLine(
            $label,
            $value,
        );

        self::assertSame($label . ': ' . $value . \PHP_EOL, $labelledLine);
    }

    public function testLabelledLineEscapesLineBreaksAndControlCharactersInValue(): void
    {
        $faker = self::faker();

        $label = \ucfirst($faker->word());

        $renderer = new Output\CompactRenderer(
            new Output\Sanitizer(),
            '/' . $faker->slug(),
        );

        $labelledLine = $renderer->labelledLine(
            $label,
            "foo\nbar\r\nbaz\rqux\e",
        );

        self::assertSame($label . ': foo\u{000A}bar\u{000D}\u{000A}baz\u{000D}qux\u{001B}' . \PHP_EOL, $labelledLine);
    }

    public function testPathReturnsPathRelativeToWorkingDirectoryWhenFileIsInsideWorkingDirectory(): void
    {
        $faker = self::faker();

        $workingDirectory = '/' . $faker->slug();
        $file = $faker->word() . '/' . $faker->word() . '.php';

        $renderer = new Output\CompactRenderer(
            new Output\Sanitizer(),
            $workingDirectory,
        );

        self::assertSame($file, $renderer->path($workingDirectory . '/' . $file));
    }

    public function testPathReturnsPathWhenFileIsOutsideWorkingDirectory(): void
    {
        $faker = self::faker();

        $workingDirectory = '/' . $faker->slug();
        $file = $workingDirectory . '-' . $faker->word() . '/' . $faker->word() . '.php';

        $renderer = new Output\CompactRenderer(
            new Output\Sanitizer(),
            $workingDirectory,
        );

        self::assertSame($file, $renderer->path($file));
    }

    public function testBodyReturnsSanitizedBodyWithEachLineThatIsNotEmptyIndentedFollowedByLineBreak(): void
    {
        $renderer = new Output\CompactRenderer(
            new Output\Sanitizer(),
            '/' . self::faker()->slug(),
        );

        self::assertSame("  foo\n\n" . '  bar\u{001B}' . \PHP_EOL, $renderer->body("foo\n\nbar\e"));
    }

    public function testStackTraceReturnsEmptyStringWhenStackTraceIsBlank(): void
    {
        $renderer = new Output\CompactRenderer(
            new Output\Sanitizer(),
            '/' . self::faker()->slug(),
        );

        self::assertSame('', $renderer->stackTrace(" \n "));
    }

    public function testStackTraceReturnsTrimmedAndIndentedStackTracePrecededByBlankLineWhenStackTraceIsNotBlank(): void
    {
        $faker = self::faker();

        $stackTrace = '/' . $faker->word() . '.php:' . $faker->numberBetween(1, 100);

        $renderer = new Output\CompactRenderer(
            new Output\Sanitizer(),
            '/' . $faker->slug(),
        );

        self::assertSame(\PHP_EOL . '  ' . $stackTrace . \PHP_EOL, $renderer->stackTrace(\PHP_EOL . $stackTrace . \PHP_EOL . \PHP_EOL));
    }

    public function testStackTraceReturnsFramesWithPathsRelativeToWorkingDirectoryWhenFilesAreInsideWorkingDirectory(): void
    {
        $faker = self::faker();

        $workingDirectory = '/' . $faker->slug();
        $frameOne = $faker->word() . '/' . $faker->word() . '.php:' . $faker->numberBetween(1);
        $frameTwo = '/' . $faker->slug() . '/' . $faker->word() . '.php:' . $faker->numberBetween(1);

        $renderer = new Output\CompactRenderer(
            new Output\Sanitizer(),
            $workingDirectory,
        );

        $expected = \PHP_EOL
            . '  ' . $frameOne . "\n"
            . '  ' . $frameTwo . \PHP_EOL;

        self::assertSame($expected, $renderer->stackTrace($workingDirectory . '/' . $frameOne . "\n" . $frameTwo));
    }
}
