<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Support;

final class ArabicBidi
{
    private const LRM = "\u{200E}"; // Left-to-Right Mark

    private const RLM = "\u{200F}"; // Right-to-Left Mark

    /**
     * Wrap LTR segments (numbers, Latin text) inside RTL text with LRM marks
     * to prevent BiDi display issues.
     */
    public static function fix(string $text): string
    {
        // Wrap sequences of digits and Latin chars with LRM marks
        return (string) preg_replace(
            '/([0-9a-zA-Z@\.\-\_\+]+)/u',
            self::LRM.'$1'.self::LRM,
            $text,
        );
    }

    /**
     * Detect the dominant text direction.
     *
     * @return 'rtl'|'ltr'
     */
    public static function direction(string $text): string
    {
        $arabicCount = preg_match_all('/[\x{0600}-\x{06FF}]/u', $text);
        $latinCount = preg_match_all('/[a-zA-Z]/u', $text);

        return $arabicCount >= $latinCount ? 'rtl' : 'ltr';
    }
}
