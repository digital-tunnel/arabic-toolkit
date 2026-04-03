<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit;

use DigitalTunnel\ArabicToolkit\Currency\MoneyToWords;
use DigitalTunnel\ArabicToolkit\Hijri\HijriConverter;
use DigitalTunnel\ArabicToolkit\Hijri\HijriDate;
use DigitalTunnel\ArabicToolkit\Support\ArabicBidi;
use DigitalTunnel\ArabicToolkit\Support\ArabicGreeting;
use DigitalTunnel\ArabicToolkit\Support\ArabicNumber;
use DigitalTunnel\ArabicToolkit\Support\ArabicPlural;
use DigitalTunnel\ArabicToolkit\Support\ArabicSlug;
use DigitalTunnel\ArabicToolkit\Support\ArabicText;
use DigitalTunnel\ArabicToolkit\Support\GenderDetector;
use DigitalTunnel\ArabicToolkit\Support\KeyboardLayout;
use DigitalTunnel\ArabicToolkit\Transliteration\ArabicTransliterator;

final class ArabicToolkit
{
    private ArabicTransliterator $transliterator;

    private MoneyToWords $moneyConverter;

    public function __construct(
        ?ArabicTransliterator $transliterator = null,
        ?MoneyToWords $moneyConverter = null,
    ) {
        $this->transliterator = $transliterator ?? new ArabicTransliterator(
            config('arabic-toolkit.dialect', 'egyptian'),
            config('arabic-toolkit.capitalize', true),
        );
        $this->moneyConverter = $moneyConverter ?? new MoneyToWords;
    }

    // ── Transliteration ─────────────────────────────────────────────

    public function transliterate(string $arabic, ?string $dialect = null): string
    {
        return $this->transliterator->transliterate($arabic, $dialect);
    }

    // ── Money to Words ──────────────────────────────────────────────

    public function moneyToWords(
        float|int $amount,
        ?string $currency = null,
        bool $appendOnly = false,
        ?string $locale = null,
    ): string {
        return $this->moneyConverter->toWords(
            $amount,
            $currency ?? config('arabic-toolkit.default_currency', 'EGP'),
            $appendOnly || config('arabic-toolkit.money.append_only', false),
            $locale ?? config('arabic-toolkit.money.locale', 'en'),
        );
    }

    // ── Text Utilities ──────────────────────────────────────────────

    public function removeHarakat(string $text): string
    {
        return ArabicText::removeHarakat($text);
    }

    public function normalizeAlef(string $text): string
    {
        return ArabicText::normalizeAlef($text);
    }

    public function toEasternDigits(string $text): string
    {
        return ArabicText::toEasternDigits($text);
    }

    public function toWesternDigits(string $text): string
    {
        return ArabicText::toWesternDigits($text);
    }

    public function isArabic(string $text): bool
    {
        return ArabicText::isArabic($text);
    }

    public function removeTatweel(string $text): string
    {
        return ArabicText::removeTatweel($text);
    }

    // ── Search Normalization ────────────────────────────────────────

    public function normalizeForSearch(string $text): string
    {
        return ArabicText::normalizeForSearch($text);
    }

    public function normalizeTaMarbuta(string $text): string
    {
        return ArabicText::normalizeTaMarbuta($text);
    }

    public function normalizeYaMaqsura(string $text): string
    {
        return ArabicText::normalizeYaMaqsura($text);
    }

    // ── Slug Generator ──────────────────────────────────────────────

    public function slug(string $text, bool $transliterate = false): string
    {
        return ArabicSlug::generate($text, $transliterate);
    }

    // ── Pluralization ───────────────────────────────────────────────

    public function pluralize(int $count, string $singular, string $dual, string $plural): string
    {
        return ArabicPlural::pluralize($count, $singular, $dual, $plural);
    }

    public function pluralForm(int $count, string $singular, string $dual, string $plural): string
    {
        return ArabicPlural::form($count, $singular, $dual, $plural);
    }

    // ── Hijri Date ──────────────────────────────────────────────────

    public function toHijri(string $date): HijriDate
    {
        $parts = explode('-', $date);

        return HijriDate::fromGregorian((int) $parts[0], (int) $parts[1], (int) $parts[2]);
    }

    /** @return array{year: int, month: int, day: int} */
    public function fromHijri(int $day, int $month, int $year): array
    {
        return HijriConverter::toGregorian($year, $month, $day);
    }

    public function hijriToday(): HijriDate
    {
        return HijriDate::today();
    }

    // ── Gender Detection ────────────────────────────────────────────

    /** @return 'male'|'female'|'unisex' */
    public function detectGender(string $name): string
    {
        return GenderDetector::detect($name);
    }

    // ── Number Formatting ───────────────────────────────────────────

    public function formatNumber(float|int $number, int $decimals = 2): string
    {
        return ArabicNumber::format($number, $decimals);
    }

    public function formatPercentage(float $value, int $decimals = 1): string
    {
        return ArabicNumber::formatPercentage($value, $decimals);
    }

    public function ordinal(int $number, string $gender = 'male'): string
    {
        return ArabicNumber::ordinal($number, $gender);
    }

    // ── Keyboard Layout ─────────────────────────────────────────────

    public function fixKeyboard(string $text, ?string $direction = null): string
    {
        return KeyboardLayout::fix($text, $direction);
    }

    /** @return array{original: string, swapped: string} */
    public function searchVariants(string $text): array
    {
        return KeyboardLayout::searchVariants($text);
    }

    // ── BiDi Helpers ────────────────────────────────────────────────

    public function bidi(string $text): string
    {
        return ArabicBidi::fix($text);
    }

    /** @return 'rtl'|'ltr' */
    public function textDirection(string $text): string
    {
        return ArabicBidi::direction($text);
    }

    // ── Greeting Generator ──────────────────────────────────────────

    public function greeting(string $name, ?string $gender = null): string
    {
        return ArabicGreeting::greeting($name, $gender);
    }

    public function salutation(string $name, ?string $gender = null): string
    {
        return ArabicGreeting::salutation($name, $gender);
    }

    public function welcome(string $name, ?string $gender = null): string
    {
        return ArabicGreeting::welcome($name, $gender);
    }
}
