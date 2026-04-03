<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Support;

final class ArabicPlural
{
    /**
     * Get the correct Arabic plural form for a count and return it with the number.
     */
    public static function pluralize(int $count, string $singular, string $dual, string $plural): string
    {
        $form = self::form($count, $singular, $dual, $plural);
        $arabicCount = ArabicText::toEasternDigits((string) $count);

        if ($count === 0) {
            return $arabicCount.' '.$form;
        }

        if ($count === 1) {
            return $form;
        }

        if ($count === 2) {
            return $form;
        }

        return $arabicCount.' '.$form;
    }

    /**
     * Get just the correct plural form without the number.
     */
    public static function form(int $count, string $singular, string $dual, string $plural): string
    {
        $abs = abs($count);

        // 0 → plural
        if ($abs === 0) {
            return $plural;
        }

        // 1 → singular
        if ($abs === 1) {
            return $singular;
        }

        // 2 → dual
        if ($abs === 2) {
            return $dual;
        }

        // 3-10 → plural (جمع قلة)
        if ($abs >= 3 && $abs <= 10) {
            return $plural;
        }

        // 11+ → singular (تمييز)
        return $singular;
    }
}
