<?php

declare(strict_types=1);

use DigitalTunnel\ArabicToolkit\Facades\ArabicToolkit;
use DigitalTunnel\ArabicToolkit\Support\ArabicBidi;
use DigitalTunnel\ArabicToolkit\Support\ArabicGreeting;
use DigitalTunnel\ArabicToolkit\Support\KeyboardLayout;

// ── Keyboard Layout ─────────────────────────────────────────────────

it('converts English typed on Arabic keyboard to Arabic', function () {
    // 'pshl' on Arabic keyboard = حسام
    $result = KeyboardLayout::fix('pshl', 'en_to_ar');
    expect($result)->toBe('حسام');
});

it('converts Arabic typed on English keyboard to English', function () {
    $result = KeyboardLayout::fix('حسام', 'ar_to_en');
    expect($result)->toBeString();
});

it('auto-detects direction', function () {
    // English text → convert to Arabic
    $result = KeyboardLayout::fix('pshl');
    expect($result)->toBe('حسام');
});

it('returns search variants', function () {
    $variants = KeyboardLayout::searchVariants('pshl');
    expect($variants)->toHaveKeys(['original', 'swapped']);
    expect($variants['original'])->toBe('pshl');
    expect($variants['swapped'])->toBe('حسام');
});

// ── BiDi Helpers ────────────────────────────────────────────────────

it('detects RTL text direction', function () {
    expect(ArabicBidi::direction('مرحبا بالعالم'))->toBe('rtl');
});

it('detects LTR text direction', function () {
    expect(ArabicBidi::direction('Hello World'))->toBe('ltr');
});

it('wraps LTR segments with BiDi marks', function () {
    $result = ArabicBidi::fix('اتصل على 0501234567');
    expect($result)->toContain('0501234567');
    // Should contain LRM marks (U+200E)
    expect(mb_strlen($result))->toBeGreaterThan(mb_strlen('اتصل على 0501234567'));
});

// ── Greeting Generator ──────────────────────────────────────────────

it('generates greeting with name', function () {
    $result = ArabicGreeting::greeting('محمد', 'male', 9); // 9 AM
    expect($result)->toBe('صباح الخير يا محمد');
});

it('generates evening greeting', function () {
    $result = ArabicGreeting::greeting('أحمد', 'male', 18); // 6 PM
    expect($result)->toBe('مساء الخير يا أحمد');
});

it('generates male salutation', function () {
    expect(ArabicGreeting::salutation('محمد', 'male'))->toBe('السيد محمد المحترم');
});

it('generates female salutation', function () {
    expect(ArabicGreeting::salutation('فاطمة', 'female'))->toBe('السيدة فاطمة المحترمة');
});

it('generates welcome message', function () {
    expect(ArabicGreeting::welcome('سارة', 'female'))->toBe('أهلاً بكِ يا سارة');
    expect(ArabicGreeting::welcome('أحمد', 'male'))->toBe('أهلاً بك يا أحمد');
});

// ── Facade Access ───────────────────────────────────────────────────

it('exposes keyboard fix through facade', function () {
    expect(ArabicToolkit::fixKeyboard('pshl'))->toBe('حسام');
});

it('exposes text direction through facade', function () {
    expect(ArabicToolkit::textDirection('مرحبا'))->toBe('rtl');
});

it('exposes greeting through facade', function () {
    $result = ArabicToolkit::greeting('محمد', 'male');
    expect($result)->toContain('محمد');
});

it('exposes salutation through facade', function () {
    expect(ArabicToolkit::salutation('فاطمة', 'female'))->toContain('السيدة');
});
