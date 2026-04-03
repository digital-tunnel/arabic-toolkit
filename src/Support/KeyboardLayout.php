<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Support;

final class KeyboardLayout
{
    /**
     * Convert text typed on the wrong keyboard layout.
     *
     * @param  'en_to_ar'|'ar_to_en'|null  $direction  Auto-detects if null
     */
    public static function fix(string $text, ?string $direction = null): string
    {
        if ($direction === null) {
            $direction = ArabicText::isArabic($text) ? 'ar_to_en' : 'en_to_ar';
        }

        if ($direction === 'en_to_ar') {
            return strtr($text, self::EN_TO_AR);
        }

        return strtr($text, self::AR_TO_EN);
    }

    /**
     * Return both the original text and the keyboard-swapped variant for search.
     *
     * @return array{original: string, swapped: string}
     */
    public static function searchVariants(string $text): array
    {
        return [
            'original' => $text,
            'swapped' => self::fix($text),
        ];
    }

    private const EN_TO_AR = [
        'q' => 'ض', 'w' => 'ص', 'e' => 'ث', 'r' => 'ق', 't' => 'ف',
        'y' => 'غ', 'u' => 'ع', 'i' => 'ه', 'o' => 'خ', 'p' => 'ح',
        '[' => 'ج', ']' => 'د', 'a' => 'ش', 's' => 'س', 'd' => 'ي',
        'f' => 'ب', 'g' => 'ل', 'h' => 'ا', 'j' => 'ت', 'k' => 'ن',
        'l' => 'م', ';' => 'ك', '\'' => 'ط', 'z' => 'ئ', 'x' => 'ء',
        'c' => 'ؤ', 'v' => 'ر', 'b' => 'لا', 'n' => 'ى', 'm' => 'ة',
        ',' => 'و', '.' => 'ز', '/' => 'ظ',
        'Q' => 'َ', 'W' => 'ً', 'E' => 'ُ', 'R' => 'ٌ', 'T' => 'لإ',
        'Y' => 'إ', 'U' => '\'', 'I' => '÷', 'O' => '×', 'P' => '؛',
        'A' => 'ِ', 'S' => 'ٍ', 'D' => ']', 'F' => '[', 'G' => 'لأ',
        'H' => 'أ', 'J' => 'ـ', 'K' => '،', 'L' => '/', 'Z' => '~',
        'X' => 'ْ', 'N' => 'آ', 'M' => '\'',
    ];

    private const AR_TO_EN = [
        'ض' => 'q', 'ص' => 'w', 'ث' => 'e', 'ق' => 'r', 'ف' => 't',
        'غ' => 'y', 'ع' => 'u', 'ه' => 'i', 'خ' => 'o', 'ح' => 'p',
        'ج' => '[', 'د' => ']', 'ش' => 'a', 'س' => 's', 'ي' => 'd',
        'ب' => 'f', 'ل' => 'g', 'ا' => 'h', 'ت' => 'j', 'ن' => 'k',
        'م' => 'l', 'ك' => ';', 'ط' => '\'', 'ئ' => 'z', 'ء' => 'x',
        'ؤ' => 'c', 'ر' => 'v', 'ى' => 'n', 'ة' => 'm', 'و' => ',',
        'ز' => '.', 'ظ' => '/',
    ];
}
