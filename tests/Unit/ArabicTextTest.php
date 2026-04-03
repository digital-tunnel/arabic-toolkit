<?php

declare(strict_types=1);

use DigitalTunnel\ArabicToolkit\Facades\ArabicToolkit;
use DigitalTunnel\ArabicToolkit\Support\ArabicText;

// ── Remove Harakat ──────────────────────────────────────────────────

it('removes all harakat (diacritics) from Arabic text', function () {
    // الحَمْدُ لِلَّهِ → الحمد لله
    $input = "\u{0627}\u{0644}\u{062D}\u{064E}\u{0645}\u{0652}\u{062F}\u{064F}";
    $expected = "\u{0627}\u{0644}\u{062D}\u{0645}\u{062F}";
    expect(ArabicText::removeHarakat($input))->toBe($expected);
});

it('removes shaddah from text', function () {
    $input = "\u{0634}\u{0651}"; // شّ
    $expected = "\u{0634}"; // ش
    expect(ArabicText::removeHarakat($input))->toBe($expected);
});

it('returns text unchanged when no harakat present', function () {
    expect(ArabicText::removeHarakat('حسام'))->toBe('حسام');
    expect(ArabicText::removeHarakat('Hello'))->toBe('Hello');
});

// ── Normalize Alef ──────────────────────────────────────────────────

it('normalizes alef variants to plain alef', function () {
    expect(ArabicText::normalizeAlef('أحمد'))->toBe('احمد');
    expect(ArabicText::normalizeAlef('إبراهيم'))->toBe('ابراهيم');
    expect(ArabicText::normalizeAlef('آدم'))->toBe('ادم');
});

it('normalizes mixed alef variants', function () {
    expect(ArabicText::normalizeAlef('أحمد إبراهيم آدم'))->toBe('احمد ابراهيم ادم');
});

it('leaves non-alef text unchanged', function () {
    expect(ArabicText::normalizeAlef('حسام'))->toBe('حسام');
});

// ── Eastern/Western Digits ──────────────────────────────────────────

it('converts western digits to eastern Arabic digits', function () {
    expect(ArabicText::toEasternDigits('2025'))->toBe('٢٠٢٥');
    expect(ArabicText::toEasternDigits('0123456789'))->toBe('٠١٢٣٤٥٦٧٨٩');
});

it('converts eastern Arabic digits to western digits', function () {
    expect(ArabicText::toWesternDigits('٢٠٢٥'))->toBe('2025');
    expect(ArabicText::toWesternDigits('٠١٢٣٤٥٦٧٨٩'))->toBe('0123456789');
});

it('handles mixed text with digits', function () {
    expect(ArabicText::toEasternDigits('Price: 100 EGP'))->toBe('Price: ١٠٠ EGP');
    expect(ArabicText::toWesternDigits('السعر: ١٠٠'))->toBe('السعر: 100');
});

it('returns text unchanged when no digits to convert', function () {
    expect(ArabicText::toEasternDigits('Hello'))->toBe('Hello');
    expect(ArabicText::toWesternDigits('حسام'))->toBe('حسام');
});

// ── Is Arabic Detection ─────────────────────────────────────────────

it('detects Arabic text', function () {
    expect(ArabicText::isArabic('حسام'))->toBeTrue();
    expect(ArabicText::isArabic('مرحبا'))->toBeTrue();
});

it('detects non-Arabic text', function () {
    expect(ArabicText::isArabic('Hello'))->toBeFalse();
    expect(ArabicText::isArabic('12345'))->toBeFalse();
    expect(ArabicText::isArabic(''))->toBeFalse();
});

it('detects mixed Arabic text as Arabic', function () {
    expect(ArabicText::isArabic('Hello حسام'))->toBeTrue();
});

// ── Remove Tatweel ──────────────────────────────────────────────────

it('removes tatweel/kashida from text', function () {
    $input = 'حـــسام'; // with tatweel
    $expected = 'حسام';
    expect(ArabicText::removeTatweel($input))->toBe($expected);
});

// ── Facade Access ───────────────────────────────────────────────────

it('exposes text utilities through the facade', function () {
    expect(ArabicToolkit::toEasternDigits('2025'))->toBe('٢٠٢٥');
    expect(ArabicToolkit::toWesternDigits('٢٠٢٥'))->toBe('2025');
    expect(ArabicToolkit::isArabic('حسام'))->toBeTrue();
    expect(ArabicToolkit::isArabic('Hello'))->toBeFalse();
});

it('exposes removeHarakat through the facade', function () {
    expect(ArabicToolkit::removeHarakat('حسام'))->toBe('حسام');
});

it('exposes normalizeAlef through the facade', function () {
    expect(ArabicToolkit::normalizeAlef('أحمد'))->toBe('احمد');
});
