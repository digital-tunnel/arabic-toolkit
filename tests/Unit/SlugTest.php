<?php

declare(strict_types=1);

use DigitalTunnel\ArabicToolkit\Facades\ArabicToolkit;
use DigitalTunnel\ArabicToolkit\Support\ArabicSlug;

it('generates Arabic slug', function () {
    expect(ArabicSlug::generate('مقالة عن البرمجة'))->toBe('مقالة-عن-البرمجة');
});

it('handles mixed Arabic and English', function () {
    expect(ArabicSlug::generate('مقالة عن PHP'))->toBe('مقالة-عن-php');
});

it('collapses multiple spaces', function () {
    expect(ArabicSlug::generate('أحمد   محمد'))->toBe('احمد-محمد');
});

it('removes harakat and tatweel', function () {
    expect(ArabicSlug::generate('مُحَمَّد'))->toBe('محمد');
});

it('normalizes alef variants', function () {
    expect(ArabicSlug::generate('أحمد إبراهيم'))->toBe('احمد-ابراهيم');
});

it('returns empty for empty input', function () {
    expect(ArabicSlug::generate(''))->toBe('');
});

it('works through the facade', function () {
    expect(ArabicToolkit::slug('مقالة عن البرمجة'))->toBe('مقالة-عن-البرمجة');
});
