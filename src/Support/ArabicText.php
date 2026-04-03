<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Support;

final class ArabicText
{
    private const WESTERN_DIGITS = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

    private const EASTERN_DIGITS = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];

    private const HARAKAT = [
        "\u{064E}", // fathah
        "\u{064F}", // dammah
        "\u{0650}", // kasrah
        "\u{0651}", // shaddah
        "\u{0652}", // sukun
        "\u{064B}", // tanwin fath
        "\u{064C}", // tanwin damm
        "\u{064D}", // tanwin kasr
        "\u{0670}", // superscript alif
    ];

    private const ALEF_VARIANTS = [
        "\u{0623}" => "\u{0627}", // أ → ا
        "\u{0625}" => "\u{0627}", // إ → ا
        "\u{0622}" => "\u{0627}", // آ → ا
    ];

    public static function removeHarakat(string $text): string
    {
        return str_replace(self::HARAKAT, '', $text);
    }

    public static function normalizeAlef(string $text): string
    {
        return str_replace(
            array_keys(self::ALEF_VARIANTS),
            array_values(self::ALEF_VARIANTS),
            $text,
        );
    }

    public static function toEasternDigits(string $text): string
    {
        return str_replace(self::WESTERN_DIGITS, self::EASTERN_DIGITS, $text);
    }

    public static function toWesternDigits(string $text): string
    {
        return str_replace(self::EASTERN_DIGITS, self::WESTERN_DIGITS, $text);
    }

    public static function isArabic(string $text): bool
    {
        // Check if string contains any Arabic Unicode characters (U+0600–U+06FF)
        return (bool) preg_match('/[\x{0600}-\x{06FF}]/u', $text);
    }

    public static function removeTatweel(string $text): string
    {
        return str_replace("\u{0640}", '', $text);
    }

    /**
     * Normalize ta marbuta ة → ه for search matching.
     */
    public static function normalizeTaMarbuta(string $text): string
    {
        return str_replace("\u{0629}", "\u{0647}", $text);
    }

    /**
     * Normalize alef maqsura ى → ي for search matching.
     */
    public static function normalizeYaMaqsura(string $text): string
    {
        return str_replace("\u{0649}", "\u{064A}", $text);
    }

    /**
     * Full normalization pipeline for Arabic search indexing.
     * Applies all normalizations to ensure consistent matching.
     */
    public static function normalizeForSearch(string $text): string
    {
        $text = self::removeHarakat($text);
        $text = self::normalizeAlef($text);
        $text = self::normalizeTaMarbuta($text);
        $text = self::normalizeYaMaqsura($text);
        $text = self::removeTatweel($text);
        $text = self::toWesternDigits($text);
        $text = (string) preg_replace('/\s+/u', ' ', $text);

        return trim($text);
    }
}
