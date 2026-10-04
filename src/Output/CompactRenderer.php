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

namespace Ergebnis\PHPUnit\AgentReporter\Output;

/**
 * @internal
 *
 * @see https://github.com/sebastianbergmann/phpunit/blob/13.5.2/src/TextUI/Output/Compact/Renderer.php
 * @see https://github.com/sebastianbergmann/phpunit/pull/6597
 */
final class CompactRenderer
{
    /**
     * Each line of the body of a record that is not empty begins with this indentation, so that text printed by tests cannot be mistaken for the header of a record or the summary line.
     */
    private const INDENTATION = '  ';

    public function __construct(
        private readonly Sanitizer $sanitizer,
        private readonly string $workingDirectory,
    ) {
    }

    /**
     * Renders the path of a file and a line in that file, with the path of a file inside the working directory relative to the working directory.
     */
    public function location(
        string $file,
        int $line,
    ): string {
        return $this->pathRelativeToWorkingDirectory($file) . ':' . $line;
    }

    /**
     * Renders the header line that starts a record ("--- TYPE: title").
     *
     * The header is always exactly one line, so that a title cannot start a record of its own.
     */
    public function header(
        string $type,
        string $title,
    ): string {
        return \sprintf(
            '%s--- %s: %s%s',
            \PHP_EOL,
            $type,
            $this->singleLine($title),
            \PHP_EOL,
        );
    }

    /**
     * Renders the header line that starts a record without a title ("--- TYPE").
     */
    public function headerWithoutTitle(string $type): string
    {
        return \sprintf(
            '%s--- %s%s',
            \PHP_EOL,
            $type,
            \PHP_EOL,
        );
    }

    /**
     * Renders one or more lines of text that belong to the current record, indenting each line that is not empty.
     */
    public function body(string $body): string
    {
        $lines = \explode(
            "\n",
            $this->sanitizer->sanitize($body),
        );

        foreach ($lines as $index => $line) {
            if ('' === $line) {
                continue;
            }

            if ("\r" === $line) {
                continue;
            }

            $lines[$index] = self::INDENTATION . $line;
        }

        return \sprintf(
            '%s%s',
            \implode(
                "\n",
                $lines,
            ),
            \PHP_EOL,
        );
    }

    /**
     * Renders a stack trace preceded by a blank line, or nothing when the stack trace is blank.
     */
    public function stackTrace(string $stackTrace): string
    {
        $stackTrace = \trim($stackTrace);

        if ('' === $stackTrace) {
            return '';
        }

        $frames = \array_map($this->pathRelativeToWorkingDirectory(...), \explode(
            "\n",
            $stackTrace,
        ));

        return \sprintf(
            '%s%s',
            \PHP_EOL,
            $this->body(\implode(
                "\n",
                $frames,
            )),
        );
    }

    /**
     * @see https://github.com/sebastianbergmann/phpunit/blob/13.5.2/src/Util/Filesystem.php
     */
    private function pathRelativeToWorkingDirectory(string $path): string
    {
        if (
            '' === $this->workingDirectory
            || !\str_starts_with($path, $this->workingDirectory)
        ) {
            return $path;
        }

        $relativePath = \mb_substr(
            $path,
            \mb_strlen($this->workingDirectory),
        );

        if (!self::isDirectorySeparator(\mb_substr($this->workingDirectory, -1))) {
            if (!self::isDirectorySeparator(\mb_substr($relativePath, 0, 1))) {
                return $path;
            }

            $relativePath = \mb_substr($relativePath, 1);
        }

        if ('' === $relativePath) {
            return $path;
        }

        return $relativePath;
    }

    private static function isDirectorySeparator(string $character): bool
    {
        return \in_array(
            $character,
            [
                '/',
                '\\',
            ],
            true,
        );
    }

    private function singleLine(string $text): string
    {
        return \str_replace(
            [
                "\r",
                "\n",
            ],
            [
                '\u{000D}',
                '\u{000A}',
            ],
            $this->sanitizer->sanitize($text),
        );
    }
}
