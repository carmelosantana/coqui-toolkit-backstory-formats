<?php

declare(strict_types=1);

/*
 * Dev/CI-only stubs of the Coqui core backstory-extractor contracts.
 *
 * At runtime this mod is installed INTO Coqui, where these classes are provided
 * by the host application (coquibot/coqui) via its own autoloader. This file is
 * loaded ONLY during this package's own development — through composer
 * autoload-dev `files` (for Pest) and phpstan `scanFiles` (for analysis) — so it
 * never co-exists with, or redeclares, the real classes when the mod is installed
 * as a dependency (autoload-dev is not loaded for installed packages).
 *
 * Keep these in sync with the source of truth:
 *   coqui/src/Backstory/Extractor/ExtractorInterface.php
 *   coqui/src/Backstory/Extractor/ExtractorResult.php
 *   coqui/src/Backstory/Extractor/BackstoryTextReader.php
 */

namespace CoquiBot\Coqui\Backstory\Extractor;

interface ExtractorInterface
{
    public function extract(string $absolutePath): ExtractorResult;

    /**
     * @return list<string>
     */
    public function supportedExtensions(): array;
}

final readonly class ExtractorResult
{
    public function __construct(
        public ?string $content,
        public bool $success,
        public ?string $error = null,
        public int $tokenEstimate = 0,
    ) {}

    public static function ok(string $content, int $tokenEstimate): self
    {
        return new self(content: $content, success: true, tokenEstimate: $tokenEstimate);
    }

    public static function fail(string $error): self
    {
        return new self(content: null, success: false, error: $error);
    }
}

final class BackstoryTextReader
{
    public static function read(string $absolutePath): ExtractorResult
    {
        $content = @file_get_contents($absolutePath);
        if ($content === false) {
            return ExtractorResult::fail('Unable to read file: ' . $absolutePath);
        }

        return ExtractorResult::ok($content, self::estimateTokens($content));
    }

    public static function estimateTokens(string $text): int
    {
        return (int) ceil(mb_strlen($text) / 4);
    }
}
