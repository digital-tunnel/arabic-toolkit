<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Transliteration;

final class CharacterMap
{
    /** @return array<string, string> */
    public static function for(string $dialect): array
    {
        return array_merge(self::base(), self::overrides($dialect));
    }

    /** @return list<string> */
    public static function diacritics(): array
    {
        return self::DIACRITICS;
    }

    /** @return list<string> */
    public static function sunLetters(): array
    {
        return self::SUN_LETTERS;
    }

    /** @return array<string, string> */
    private static function base(): array
    {
        return [
            "\u{0627}" => 'a',   // ا alif
            "\u{0623}" => 'a',   // أ alif with hamza above
            "\u{0625}" => 'e',   // إ alif with hamza below
            "\u{0622}" => 'aa',  // آ alif with madda
            "\u{0628}" => 'b',   // ب ba
            "\u{062A}" => 't',   // ت ta
            "\u{062B}" => 'th',  // ث tha
            "\u{062C}" => 'g',   // ج jim (Egyptian default)
            "\u{062D}" => 'h',   // ح ha
            "\u{062E}" => 'kh',  // خ kha
            "\u{062F}" => 'd',   // د dal
            "\u{0630}" => 'dh',  // ذ dhal
            "\u{0631}" => 'r',   // ر ra
            "\u{0632}" => 'z',   // ز zay
            "\u{0633}" => 's',   // س sin
            "\u{0634}" => 'sh',  // ش shin
            "\u{0635}" => 's',   // ص sad
            "\u{0636}" => 'd',   // ض dad
            "\u{0637}" => 't',   // ط ta
            "\u{0638}" => 'z',   // ظ za
            "\u{0639}" => 'a',   // ع ain
            "\u{063A}" => 'gh',  // غ ghain
            "\u{0641}" => 'f',   // ف fa
            "\u{0642}" => 'q',   // ق qaf
            "\u{0643}" => 'k',   // ك kaf
            "\u{0644}" => 'l',   // ل lam
            "\u{0645}" => 'm',   // م mim
            "\u{0646}" => 'n',   // ن nun
            "\u{0647}" => 'h',   // ه ha
            "\u{0648}" => 'w',   // و waw
            "\u{064A}" => 'y',   // ي ya
            "\u{0629}" => 'a',   // ة ta marbuta
            "\u{0621}" => '',    // ء hamza
            "\u{0624}" => 'o',   // ؤ waw with hamza
            "\u{0626}" => 'e',   // ئ ya with hamza
            "\u{0649}" => 'a',   // ى alif maqsura
            "\u{0640}" => '',    // ـ tatweel/kashida
        ];
    }

    /** @return array<string, string> */
    private static function overrides(string $dialect): array
    {
        return match ($dialect) {
            'egyptian' => [
                "\u{062C}" => 'g',   // ج jim → g
                "\u{0642}" => 'q',   // ق qaf → q
                "\u{062B}" => 'th',  // ث tha → th
                "\u{0630}" => 'dh',  // ذ dhal → dh
                "\u{0638}" => 'z',   // ظ za → z
            ],
            'levantine' => [
                "\u{062C}" => 'j',   // ج jim → j
                "\u{0642}" => '\'',  // ق qaf → glottal stop
                "\u{062B}" => 't',   // ث tha → t
                "\u{0630}" => 'z',   // ذ dhal → z
                "\u{0638}" => 'z',   // ظ za → z
            ],
            'gulf' => [
                "\u{062C}" => 'j',   // ج jim → j
                "\u{0642}" => 'g',   // ق qaf → g
                "\u{062B}" => 'th',  // ث tha → th
                "\u{0630}" => 'dh',  // ذ dhal → dh
                "\u{0638}" => 'dh',  // ظ za → dh
            ],
            default => [],
        };
    }

    private const DIACRITICS = [
        "\u{064E}", // fathah
        "\u{064F}", // dammah
        "\u{0650}", // kasrah
        "\u{0652}", // sukun
        "\u{064B}", // tanwin fath
        "\u{064C}", // tanwin damm
        "\u{064D}", // tanwin kasr
        "\u{0670}", // superscript alif
    ];

    public const SHADDAH = "\u{0651}";

    private const SUN_LETTERS = [
        "\u{062A}", // ت
        "\u{062B}", // ث
        "\u{062F}", // د
        "\u{0630}", // ذ
        "\u{0631}", // ر
        "\u{0632}", // ز
        "\u{0633}", // س
        "\u{0634}", // ش
        "\u{0635}", // ص
        "\u{0636}", // ض
        "\u{0637}", // ط
        "\u{0638}", // ظ
        "\u{0644}", // ل
        "\u{0646}", // ن
    ];
}
