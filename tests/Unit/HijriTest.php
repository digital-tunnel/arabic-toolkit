<?php

declare(strict_types=1);

use DigitalTunnel\ArabicToolkit\Facades\ArabicToolkit;
use DigitalTunnel\ArabicToolkit\Hijri\HijriConverter;
use DigitalTunnel\ArabicToolkit\Hijri\HijriDate;

it('converts Gregorian to Hijri', function () {
    $hijri = HijriDate::fromGregorian(2026, 4, 4);
    expect($hijri->year)->toBeGreaterThan(1440);
    expect($hijri->month)->toBeGreaterThanOrEqual(1)->toBeLessThanOrEqual(12);
    expect($hijri->day)->toBeGreaterThanOrEqual(1)->toBeLessThanOrEqual(30);
});

it('formats Hijri date in English', function () {
    $hijri = HijriDate::fromGregorian(2026, 4, 4);
    $formatted = $hijri->format('j F Y');
    expect($formatted)->toMatch('/^\d{1,2} [A-Za-z\s\']+ \d{4}$/');
});

it('formats Hijri date in Arabic', function () {
    $hijri = HijriDate::fromGregorian(2026, 4, 4);
    $formatted = $hijri->format('j F Y', 'ar');
    // Should contain Arabic month name and Eastern digits
    expect($formatted)->toMatch('/[٠-٩]/u');
});

it('returns month name in both locales', function () {
    $hijri = new HijriDate(1, 9, 1447); // Ramadan
    expect($hijri->monthName('en'))->toBe('Ramadan');
    expect($hijri->monthName('ar'))->toBe('رمضان');
});

it('converts Hijri back to Gregorian', function () {
    $hijri = HijriDate::fromGregorian(2026, 4, 4);
    $gregorian = HijriConverter::toGregorian($hijri->year, $hijri->month, $hijri->day);
    // Should be close to original (±1 day due to algorithm)
    expect($gregorian['year'])->toBe(2026);
    expect($gregorian['month'])->toBe(4);
});

it('gets today in Hijri', function () {
    $today = HijriDate::today();
    expect($today->year)->toBeGreaterThan(1440);
});

it('works through the facade', function () {
    $hijri = ArabicToolkit::toHijri('2026-04-04');
    expect($hijri)->toBeInstanceOf(HijriDate::class);
    expect($hijri->year)->toBeGreaterThan(1440);
});

it('converts from Hijri through facade', function () {
    $gregorian = ArabicToolkit::fromHijri(1, 9, 1447);
    expect($gregorian)->toHaveKeys(['year', 'month', 'day']);
});
