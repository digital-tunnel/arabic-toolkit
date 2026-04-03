<?php

declare(strict_types=1);

use DigitalTunnel\ArabicToolkit\Facades\ArabicToolkit;
use DigitalTunnel\ArabicToolkit\Support\GenderDetector;

it('detects male names', function () {
    expect(GenderDetector::detect('محمد'))->toBe('male');
    expect(GenderDetector::detect('أحمد'))->toBe('male');
    expect(GenderDetector::detect('علي'))->toBe('male');
    expect(GenderDetector::detect('خالد'))->toBe('male');
});

it('detects female names from dictionary', function () {
    expect(GenderDetector::detect('فاطمة'))->toBe('female');
    expect(GenderDetector::detect('عائشة'))->toBe('female');
    expect(GenderDetector::detect('مريم'))->toBe('female');
    expect(GenderDetector::detect('سارة'))->toBe('female');
});

it('detects female by ta marbuta ending', function () {
    expect(GenderDetector::detect('كريمة'))->toBe('female');
    expect(GenderDetector::detect('سعيدة'))->toBe('female');
});

it('detects female by alef maqsura ending', function () {
    expect(GenderDetector::detect('سلمى'))->toBe('female');
    expect(GenderDetector::detect('ليلى'))->toBe('female');
});

it('detects female by اء ending', function () {
    expect(GenderDetector::detect('أسماء'))->toBe('female');
    expect(GenderDetector::detect('شيماء'))->toBe('female');
});

it('detects unisex names', function () {
    expect(GenderDetector::detect('إحسان'))->toBe('unisex');
});

it('returns unisex for empty input', function () {
    expect(GenderDetector::detect(''))->toBe('unisex');
});

it('works through the facade', function () {
    expect(ArabicToolkit::detectGender('فاطمة'))->toBe('female');
    expect(ArabicToolkit::detectGender('محمد'))->toBe('male');
});
