<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Support;

final class ArabicNumber
{
    public static function format(float|int $number, int $decimals = 2): string
    {
        $formatted = number_format($number, $decimals, '٫', '٬');

        return ArabicText::toEasternDigits($formatted);
    }

    public static function formatPercentage(float $value, int $decimals = 1): string
    {
        $formatted = number_format($value * 100, $decimals, '٫', '٬');

        return ArabicText::toEasternDigits($formatted).'٪';
    }

    /**
     * Convert a number to its Arabic ordinal form.
     */
    public static function ordinal(int $number, string $gender = 'male'): string
    {
        if ($number >= 1 && $number <= 10) {
            return $gender === 'female'
                ? (self::ORDINALS_FEMALE[$number] ?? self::fallbackOrdinal($number))
                : (self::ORDINALS_MALE[$number] ?? self::fallbackOrdinal($number));
        }

        return self::fallbackOrdinal($number);
    }

    private static function fallbackOrdinal(int $number): string
    {
        return ArabicText::toEasternDigits((string) $number);
    }

    private const ORDINALS_MALE = [
        1 => 'الأول',
        2 => 'الثاني',
        3 => 'الثالث',
        4 => 'الرابع',
        5 => 'الخامس',
        6 => 'السادس',
        7 => 'السابع',
        8 => 'الثامن',
        9 => 'التاسع',
        10 => 'العاشر',
    ];

    private const ORDINALS_FEMALE = [
        1 => 'الأولى',
        2 => 'الثانية',
        3 => 'الثالثة',
        4 => 'الرابعة',
        5 => 'الخامسة',
        6 => 'السادسة',
        7 => 'السابعة',
        8 => 'الثامنة',
        9 => 'التاسعة',
        10 => 'العاشرة',
    ];
}
