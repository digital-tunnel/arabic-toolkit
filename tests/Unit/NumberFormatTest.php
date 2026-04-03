<?php

declare(strict_types=1);

use DigitalTunnel\ArabicToolkit\Facades\ArabicToolkit;
use DigitalTunnel\ArabicToolkit\Support\ArabicNumber;

it('formats numbers with Eastern Arabic digits', function () {
    expect(ArabicNumber::format(1234567.89))->toBe('١٬٢٣٤٬٥٦٧٫٨٩');
});

it('formats numbers with custom decimals', function () {
    expect(ArabicNumber::format(1234, 0))->toBe('١٬٢٣٤');
});

it('formats percentage', function () {
    expect(ArabicNumber::formatPercentage(0.157))->toBe('١٥٫٧٪');
});

it('returns male ordinals', function () {
    expect(ArabicNumber::ordinal(1))->toBe('الأول');
    expect(ArabicNumber::ordinal(3))->toBe('الثالث');
    expect(ArabicNumber::ordinal(10))->toBe('العاشر');
});

it('returns female ordinals', function () {
    expect(ArabicNumber::ordinal(1, 'female'))->toBe('الأولى');
    expect(ArabicNumber::ordinal(3, 'female'))->toBe('الثالثة');
});

it('falls back to digits for ordinals > 10', function () {
    expect(ArabicNumber::ordinal(15))->toBe('١٥');
});

it('works through the facade', function () {
    expect(ArabicToolkit::formatNumber(1234.56))->toBe('١٬٢٣٤٫٥٦');
    expect(ArabicToolkit::ordinal(1))->toBe('الأول');
});
