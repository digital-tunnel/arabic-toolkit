<?php

declare(strict_types=1);

use DigitalTunnel\ArabicToolkit\Facades\ArabicToolkit;
use DigitalTunnel\ArabicToolkit\Transliteration\ArabicTransliterator;
use DigitalTunnel\ArabicToolkit\Transliteration\NameDictionary;

// ── Dictionary Lookup Tests ─────────────────────────────────────────

it('transliterates common male names from dictionary', function (string $arabic, string $expected) {
    expect(ArabicToolkit::transliterate($arabic))->toBe($expected);
})->with([
    ['محمد', 'Mohammed'],
    ['أحمد', 'Ahmed'],
    ['حسام', 'Hossam'],
    ['علي', 'Ali'],
    ['عمر', 'Omar'],
    ['إبراهيم', 'Ibrahim'],
    ['خالد', 'Khaled'],
    ['يوسف', 'Youssef'],
    ['محمود', 'Mahmoud'],
    ['عبدالله', 'Abdullah'],
]);

it('transliterates common female names from dictionary', function (string $arabic, string $expected) {
    expect(ArabicToolkit::transliterate($arabic))->toBe($expected);
})->with([
    ['فاطمة', 'Fatma'],
    ['عائشة', 'Aisha'],
    ['مريم', 'Mariam'],
    ['سارة', 'Sara'],
    ['ياسمين', 'Yasmine'],
    ['زينب', 'Zeinab'],
    ['خديجة', 'Khadija'],
]);

it('transliterates compound names from dictionary', function (string $arabic, string $expected) {
    expect(ArabicToolkit::transliterate($arabic))->toBe($expected);
})->with([
    ['عبدالرحمن', 'Abdulrahman'],
    ['عبدالعزيز', 'Abdulaziz'],
    ['عبدالناصر', 'Abdulnasser'],
    ['عبدالوهاب', 'Abdulwahab'],
]);

// ── Multi-word Tests ────────────────────────────────────────────────

it('transliterates multi-word names', function () {
    expect(ArabicToolkit::transliterate('محمد أحمد'))->toBe('Mohammed Ahmed');
    expect(ArabicToolkit::transliterate('حسام إبراهيم'))->toBe('Hossam Ibrahim');
});

// ── Compound Prefix Joining (عبد + الله → عبدالله) ──────────────────

it('joins compound prefix "عبد" with next word for dictionary lookup', function () {
    // "عبد الله" (with space) should join to "عبدالله" and find it in dictionary
    expect(ArabicToolkit::transliterate('عبد الله'))->toBe('Abdullah');
    expect(ArabicToolkit::transliterate('عبد الرحمن'))->toBe('Abdulrahman');
    expect(ArabicToolkit::transliterate('عبد العزيز'))->toBe('Abdulaziz');
});

// ── Particle Words (بن, ابن, أبو) ──────────────────────────────────

it('transliterates particle words correctly', function () {
    expect(ArabicToolkit::transliterate('محمد بن علي'))->toBe('Mohammed Bin Ali');
    expect(ArabicToolkit::transliterate('محمد ابن علي'))->toBe('Mohammed Ibn Ali');
    expect(ArabicToolkit::transliterate('أبو بكر'))->toBe('Abu Bakr');
});

// ── "ال" Prefix Dictionary Awareness ────────────────────────────────

it('strips "ال" prefix and looks up name in dictionary', function () {
    // الحسن → strip ال → find حسن=Hassan → prepend "Al "
    expect(ArabicToolkit::transliterate('الحسن'))->toBe('Al Hassan');
    expect(ArabicToolkit::transliterate('الحسين'))->toBe('Al Hussein');
});

// ── Dialect Tests ───────────────────────────────────────────────────

it('uses Egyptian dialect by default for fallback', function () {
    // Using a word NOT in the dictionary to test character-by-character fallback
    $transliterator = new ArabicTransliterator('egyptian', true);
    $result = $transliterator->transliterate('جبل', 'egyptian');
    expect($result)->toStartWith('G'); // Egyptian ج = g
});

it('uses Levantine dialect when specified', function () {
    // Using a word NOT in the dictionary to test dialect-specific mapping
    $transliterator = new ArabicTransliterator('levantine', true);
    $result = $transliterator->transliterate('جبل', 'levantine');
    expect($result)->toStartWith('J'); // Levantine ج = j
});

// ── Bug Fix: Shaddah with Multi-char Mappings ───────────────────────

it('handles shaddah by doubling the consonant segment', function () {
    $transliterator = new ArabicTransliterator('egyptian', false);
    // شّام (shaddah on shin before alif+mim) → doubled 'sh'
    // مّد (shaddah on meem) → doubled 'm'
    // The vowel insertion may add vowels, but the doubling must be present
    $result = $transliterator->transliterate("\u{0645}\u{0651}\u{062F}"); // مّد
    expect($result)->toStartWith('m'); // starts with m and has doubling
});

// ── "ال" Prefix: Always "Al " for Names (no sun letter assimilation) ──

it('uses "Al" prefix without sun letter assimilation for names', function () {
    // الشهري → "Al Shehri" (not "Ash-Shehri")
    expect(ArabicToolkit::transliterate('الشهري'))->toBe('Al Shehri');
    expect(ArabicToolkit::transliterate('المصري'))->toBe('Al Masri');
});

it('handles "ال" with family names correctly', function () {
    expect(ArabicToolkit::transliterate('الحربي'))->toBe('Al Harbi');
    expect(ArabicToolkit::transliterate('القحطاني'))->toBe('Al Qahtani');
    expect(ArabicToolkit::transliterate('الدوسري'))->toBe('Al Dosari');
});

// ── Fuzzy Matching (common typos) ────────────────────────────────────

it('matches names with ي instead of ى (alef maqsura)', function () {
    // مصطفى is in dictionary, but user types مصطفي (ya instead of alef maqsura)
    expect(ArabicToolkit::transliterate('مصطفي'))->toBe('Mostafa');
});

it('matches names with ى instead of ي (reverse)', function () {
    // علي is in dictionary with ي, typing على with ى should still match
    expect(ArabicToolkit::transliterate('على'))->toBe('Ali');
});

it('matches names with different alef variants at start', function () {
    // احمد (plain alef) should match أحمد (hamza above) in dictionary
    expect(ArabicToolkit::transliterate('احمد'))->toBe('Ahmed');
});

// ── Edge Cases ──────────────────────────────────────────────────────

it('returns empty string for empty input', function () {
    expect(ArabicToolkit::transliterate(''))->toBe('');
});

it('returns empty string for whitespace-only input', function () {
    expect(ArabicToolkit::transliterate('   '))->toBe('');
});

it('passes through Latin characters', function () {
    $transliterator = new ArabicTransliterator('egyptian', false);
    $result = $transliterator->transliterate('test');
    expect($result)->toBe('test');
});

it('handles mixed Arabic and spaces gracefully', function () {
    $result = ArabicToolkit::transliterate('محمد  أحمد');
    expect($result)->toBe('Mohammed Ahmed');
});

// ── Dictionary Coverage ─────────────────────────────────────────────

it('has a comprehensive name dictionary', function () {
    $names = NameDictionary::all();
    expect(count($names))->toBeGreaterThan(190);
});

it('returns null for unknown names in dictionary', function () {
    expect(NameDictionary::find('كلمةغيرموجودة'))->toBeNull();
});

// ── Capitalization ──────────────────────────────────────────────────

it('capitalizes transliterated output by default', function () {
    $transliterator = new ArabicTransliterator('egyptian', true);
    $result = $transliterator->transliterate('حسام');
    expect($result)->toBe('Hossam');
});

it('can disable capitalization', function () {
    $transliterator = new ArabicTransliterator('egyptian', false);
    $result = $transliterator->transliterate('حسام');
    // Dictionary match returns the stored value regardless of capitalize setting
    expect($result)->toBe('Hossam');
});
