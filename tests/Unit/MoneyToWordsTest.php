<?php

declare(strict_types=1);

use DigitalTunnel\ArabicToolkit\Currency\CurrencyRegistry;
use DigitalTunnel\ArabicToolkit\Currency\MoneyToWords;
use DigitalTunnel\ArabicToolkit\Currency\NumberToWords;
use DigitalTunnel\ArabicToolkit\Currency\NumberToWordsArabic;
use DigitalTunnel\ArabicToolkit\Facades\ArabicToolkit;

// ── NumberToWords Unit Tests ────────────────────────────────────────

it('converts zero', function () {
    expect(NumberToWords::convert(0))->toBe('Zero');
});

it('converts single digits', function (int $number, string $expected) {
    expect(NumberToWords::convert($number))->toBe($expected);
})->with([
    [1, 'One'],
    [2, 'Two'],
    [5, 'Five'],
    [9, 'Nine'],
]);

it('converts teens', function (int $number, string $expected) {
    expect(NumberToWords::convert($number))->toBe($expected);
})->with([
    [10, 'Ten'],
    [11, 'Eleven'],
    [12, 'Twelve'],
    [13, 'Thirteen'],
    [15, 'Fifteen'],
    [19, 'Nineteen'],
]);

it('converts tens', function (int $number, string $expected) {
    expect(NumberToWords::convert($number))->toBe($expected);
})->with([
    [20, 'Twenty'],
    [21, 'Twenty-One'],
    [42, 'Forty-Two'],
    [99, 'Ninety-Nine'],
]);

it('converts hundreds', function (int $number, string $expected) {
    expect(NumberToWords::convert($number))->toBe($expected);
})->with([
    [100, 'One Hundred'],
    [101, 'One Hundred One'],
    [250, 'Two Hundred Fifty'],
    [999, 'Nine Hundred Ninety-Nine'],
]);

it('converts thousands', function (int $number, string $expected) {
    expect(NumberToWords::convert($number))->toBe($expected);
})->with([
    [1000, 'One Thousand'],
    [1500, 'One Thousand Five Hundred'],
    [2345, 'Two Thousand Three Hundred Forty-Five'],
    [10000, 'Ten Thousand'],
    [100000, 'One Hundred Thousand'],
]);

it('converts millions', function (int $number, string $expected) {
    expect(NumberToWords::convert($number))->toBe($expected);
})->with([
    [1000000, 'One Million'],
    [2345678, 'Two Million Three Hundred Forty-Five Thousand Six Hundred Seventy-Eight'],
]);

it('converts billions', function () {
    expect(NumberToWords::convert(1000000000))->toBe('One Billion');
});

it('converts negative numbers', function () {
    expect(NumberToWords::convert(-5))->toBe('Negative Five');
    expect(NumberToWords::convert(-1500))->toBe('Negative One Thousand Five Hundred');
});

// ── MoneyToWords English Tests ──────────────────────────────────────

it('converts money with main and fractional units', function () {
    $converter = new MoneyToWords;
    expect($converter->toWords(1500.50, 'EGP'))
        ->toBe('One Thousand Five Hundred Egyptian Pounds and Fifty Piastres');
});

it('converts money with singular currency', function () {
    $converter = new MoneyToWords;
    expect($converter->toWords(1, 'USD'))->toBe('One US Dollar');
});

it('converts money with plural currency', function () {
    $converter = new MoneyToWords;
    expect($converter->toWords(2, 'USD'))->toBe('Two US Dollars');
});

it('converts zero amount', function () {
    $converter = new MoneyToWords;
    expect($converter->toWords(0, 'EGP'))->toBe('Zero Egyptian Pounds');
});

it('converts fractional-only amount', function () {
    $converter = new MoneyToWords;
    expect($converter->toWords(0.50, 'EGP'))->toBe('Fifty Piastres');
});

it('converts one penny correctly', function () {
    $converter = new MoneyToWords;
    expect($converter->toWords(0.01, 'GBP'))->toBe('One Penny');
});

it('converts multiple pence correctly', function () {
    $converter = new MoneyToWords;
    expect($converter->toWords(0.02, 'GBP'))->toBe('Two Pence');
});

it('handles negative money', function () {
    $converter = new MoneyToWords;
    expect($converter->toWords(-100, 'EGP'))->toBe('Negative One Hundred Egyptian Pounds');
});

it('handles 3-decimal currencies like KWD', function () {
    $converter = new MoneyToWords;
    expect($converter->toWords(1.001, 'KWD'))->toBe('One Kuwaiti Dinar and One Fils');
});

it('handles large amounts', function () {
    $converter = new MoneyToWords;
    expect($converter->toWords(1000000, 'SAR'))->toBe('One Million Saudi Riyals');
});

it('handles whole number with no fractional part', function () {
    $converter = new MoneyToWords;
    expect($converter->toWords(2500, 'USD'))->toBe('Two Thousand Five Hundred US Dollars');
});

// ── "Only" Suffix Tests ─────────────────────────────────────────────

it('appends "Only" when requested in English', function () {
    $converter = new MoneyToWords;
    expect($converter->toWords(1500, 'EGP', appendOnly: true))
        ->toBe('One Thousand Five Hundred Egyptian Pounds Only');
});

it('appends "Only" with fractional amounts', function () {
    $converter = new MoneyToWords;
    expect($converter->toWords(1500.50, 'EGP', appendOnly: true))
        ->toBe('One Thousand Five Hundred Egyptian Pounds and Fifty Piastres Only');
});

// ── Arabic Locale Tests ─────────────────────────────────────────────

it('converts to Arabic words with locale ar', function () {
    $converter = new MoneyToWords;
    $result = $converter->toWords(1500, 'EGP', locale: 'ar');
    expect($result)->toContain('ألف');
    expect($result)->toContain('خمسمائة');
    expect($result)->toContain('جنيه مصري');
});

it('appends فقط in Arabic locale', function () {
    $converter = new MoneyToWords;
    $result = $converter->toWords(100, 'EGP', appendOnly: true, locale: 'ar');
    expect($result)->toEndWith('فقط');
});

it('handles negative amounts in Arabic', function () {
    $converter = new MoneyToWords;
    $result = $converter->toWords(-100, 'EGP', locale: 'ar');
    expect($result)->toStartWith('سالب');
});

// ── NumberToWordsArabic Tests ───────────────────────────────────────

it('converts zero to Arabic', function () {
    expect(NumberToWordsArabic::convert(0))->toBe('صفر');
});

it('converts basic Arabic numbers', function (int $number, string $expected) {
    expect(NumberToWordsArabic::convert($number))->toBe($expected);
})->with([
    [1, 'واحد'],
    [2, 'اثنان'],
    [10, 'عشرة'],
    [100, 'مائة'],
    [1000, 'ألف'],
    [2000, 'ألفان'],
]);

it('converts compound Arabic numbers', function () {
    $result = NumberToWordsArabic::convert(1500);
    expect($result)->toContain('ألف');
    expect($result)->toContain('خمسمائة');
});

it('converts negative Arabic numbers', function () {
    expect(NumberToWordsArabic::convert(-5))->toBe('سالب خمسة');
});

// ── CurrencyRegistry Tests ──────────────────────────────────────────

it('recognizes supported currencies', function () {
    expect(CurrencyRegistry::has('EGP'))->toBeTrue();
    expect(CurrencyRegistry::has('USD'))->toBeTrue();
    expect(CurrencyRegistry::has('SAR'))->toBeTrue();
    expect(CurrencyRegistry::has('KWD'))->toBeTrue();
});

it('is case-insensitive for currency codes', function () {
    expect(CurrencyRegistry::has('egp'))->toBeTrue();
    expect(CurrencyRegistry::has('usd'))->toBeTrue();
});

it('rejects unsupported currencies', function () {
    expect(CurrencyRegistry::has('XYZ'))->toBeFalse();
});

it('throws on unsupported currency get', function () {
    CurrencyRegistry::get('XYZ');
})->throws(InvalidArgumentException::class, 'Unsupported currency: XYZ');

it('lists all supported currency codes', function () {
    $supported = CurrencyRegistry::supported();
    expect($supported)->toContain('EGP', 'SAR', 'AED', 'USD', 'EUR', 'GBP', 'KWD');
    expect(count($supported))->toBe(12);
});

it('has Arabic currency names', function () {
    $egp = CurrencyRegistry::get('EGP');
    expect($egp['main_singular_ar'])->toBe('جنيه مصري');
    expect($egp['main_dual_ar'])->toBe('جنيهان مصريان');
    expect($egp['main_plural_ar'])->toBe('جنيهات مصرية');
});

it('returns correct Arabic currency name based on quantity', function () {
    expect(CurrencyRegistry::arabicName('EGP', 1))->toBe('جنيه مصري');
    expect(CurrencyRegistry::arabicName('EGP', 2))->toBe('جنيهان مصريان');
    expect(CurrencyRegistry::arabicName('EGP', 5))->toBe('جنيهات مصرية');
    expect(CurrencyRegistry::arabicName('EGP', 11))->toBe('جنيه مصري');
});

// ── Facade Integration Tests ────────────────────────────────────────

it('works through the facade for transliteration', function () {
    expect(ArabicToolkit::transliterate('حسام'))->toBe('Hossam');
});

it('works through the facade for money conversion', function () {
    expect(ArabicToolkit::moneyToWords(100, 'USD'))->toBe('One Hundred US Dollars');
});

it('works through the facade for money with Only', function () {
    expect(ArabicToolkit::moneyToWords(100, 'USD', appendOnly: true))
        ->toBe('One Hundred US Dollars Only');
});

it('works through the facade for Arabic money', function () {
    $result = ArabicToolkit::moneyToWords(100, 'EGP', locale: 'ar');
    expect($result)->toContain('مائة');
});
