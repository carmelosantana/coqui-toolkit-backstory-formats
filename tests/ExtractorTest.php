<?php

declare(strict_types=1);

use CoquiBot\Toolkits\BackstoryFormats\DocxExtractor;
use CoquiBot\Toolkits\BackstoryFormats\HtmlExtractor;
use CoquiBot\Toolkits\BackstoryFormats\PdfExtractor;

beforeEach(function () {
    $this->tempDir = sys_get_temp_dir() . '/backstory-formats-' . bin2hex(random_bytes(4));
    mkdir($this->tempDir, 0755, true);
});

afterEach(function () {
    cleanupTree($this->tempDir);
});

test('DocxExtractor reads docm files as Word OOXML documents', function () {
    $path = $this->tempDir . '/story.docm';
    createTestDocx($path, ['First paragraph', 'Second paragraph']);

    $extractor = new DocxExtractor();
    $result = $extractor->extract($path);

    expect($result->success)->toBeTrue();
    expect($result->content)->toContain('First paragraph');
    expect($result->content)->toContain('Second paragraph');
    expect($extractor->supportedExtensions())->toContain('docm');
});

test('HtmlExtractor sanitizes and converts html to markdown', function () {
    $path = $this->tempDir . '/profile.html';
    file_put_contents($path, '<h1>Title</h1><script>alert(1)</script><p>Hello <strong>world</strong>.</p>');

    $extractor = new HtmlExtractor();
    $result = $extractor->extract($path);

    expect($result->success)->toBeTrue();
    expect($result->content)->toContain('# Title');
    expect($result->content)->toContain('Hello **world**.');
    expect($result->content)->not->toContain('alert(1)');
});

test('HtmlExtractor strips dangerous href values', function () {
    $path = $this->tempDir . '/links.html';
    file_put_contents($path, '<p><a href="javascript:alert(1)">Click</a></p>');

    $extractor = new HtmlExtractor();
    $result = $extractor->extract($path);

    expect($result->success)->toBeTrue();
    expect($result->content)->toContain('Click');
    expect($result->content)->not->toContain('javascript:');
});

test('PdfExtractor reports its supported extension', function () {
    expect((new PdfExtractor())->supportedExtensions())->toBe(['pdf']);
});

test('PdfExtractor fails cleanly on a non-pdf file', function () {
    $path = $this->tempDir . '/not.pdf';
    file_put_contents($path, 'this is not a pdf');

    $result = (new PdfExtractor())->extract($path);

    expect($result->success)->toBeFalse();
    expect($result->error)->toContain('PDF');
});
