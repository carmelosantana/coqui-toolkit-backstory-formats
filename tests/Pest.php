<?php

declare(strict_types=1);

/**
 * @param list<string> $paragraphs
 */
function createTestDocx(string $path, array $paragraphs): void
{
    $document = new \PhpOffice\PhpWord\PhpWord();
    $section = $document->addSection();

    foreach ($paragraphs as $paragraph) {
        $section->addText($paragraph);
    }

    $writer = \PhpOffice\PhpWord\IOFactory::createWriter($document, 'Word2007');
    $writer->save($path);
}

function cleanupTree(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }
    $items = new \RecursiveIteratorIterator(
        new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS),
        \RecursiveIteratorIterator::CHILD_FIRST,
    );
    foreach ($items as $item) {
        $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
    }
    rmdir($dir);
}
