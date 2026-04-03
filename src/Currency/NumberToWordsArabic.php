<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Currency;

final class NumberToWordsArabic
{
    public static function convert(int $number): string
    {
        if ($number === 0) {
            return 'صفر';
        }

        if ($number < 0) {
            return 'سالب '.self::convert(abs($number));
        }

        return trim(self::convertChunk($number));
    }

    private static function convertChunk(int $number): string
    {
        if ($number === 0) {
            return '';
        }

        // Handle trillions
        if ($number >= 1_000_000_000_000) {
            return self::buildScaleSegment($number, 1_000_000_000_000, self::TRILLION);
        }

        // Handle billions
        if ($number >= 1_000_000_000) {
            return self::buildScaleSegment($number, 1_000_000_000, self::BILLION);
        }

        // Handle millions
        if ($number >= 1_000_000) {
            return self::buildScaleSegment($number, 1_000_000, self::MILLION);
        }

        // Handle thousands
        if ($number >= 1000) {
            return self::buildScaleSegment($number, 1000, self::THOUSAND);
        }

        // Handle hundreds
        if ($number >= 100) {
            $hundreds = intdiv($number, 100);
            $remainder = $number % 100;

            $result = self::HUNDREDS[$hundreds];

            if ($remainder > 0) {
                $result .= ' و'.self::convertBelow100($remainder);
            }

            return $result;
        }

        return self::convertBelow100($number);
    }

    /**
     * @param  array{1: string, 2: string, plural: string}  $scaleNames
     */
    private static function buildScaleSegment(int $number, int $divisor, array $scaleNames): string
    {
        $quotient = intdiv($number, $divisor);
        $remainder = $number % $divisor;

        if ($quotient === 1) {
            $result = $scaleNames[1];
        } elseif ($quotient === 2) {
            $result = $scaleNames[2];
        } elseif ($quotient >= 3 && $quotient <= 10) {
            $result = self::convertChunk($quotient).' '.$scaleNames['plural'];
        } else {
            $result = self::convertChunk($quotient).' '.$scaleNames[1];
        }

        if ($remainder > 0) {
            $result .= ' و'.self::convertChunk($remainder);
        }

        return $result;
    }

    private static function convertBelow100(int $number): string
    {
        if ($number <= 0) {
            return '';
        }

        if ($number <= 12) {
            return self::ONES[$number];
        }

        if ($number <= 19) {
            return self::TEENS[$number];
        }

        $tensDigit = intdiv($number, 10);
        $onesDigit = $number % 10;

        if ($onesDigit === 0) {
            return self::TENS[$tensDigit];
        }

        return self::ONES[$onesDigit].' و'.self::TENS[$tensDigit];
    }

    private const ONES = [
        1 => 'واحد',
        2 => 'اثنان',
        3 => 'ثلاثة',
        4 => 'أربعة',
        5 => 'خمسة',
        6 => 'ستة',
        7 => 'سبعة',
        8 => 'ثمانية',
        9 => 'تسعة',
        10 => 'عشرة',
        11 => 'أحد عشر',
        12 => 'اثنا عشر',
    ];

    private const TEENS = [
        13 => 'ثلاثة عشر',
        14 => 'أربعة عشر',
        15 => 'خمسة عشر',
        16 => 'ستة عشر',
        17 => 'سبعة عشر',
        18 => 'ثمانية عشر',
        19 => 'تسعة عشر',
    ];

    private const TENS = [
        2 => 'عشرون',
        3 => 'ثلاثون',
        4 => 'أربعون',
        5 => 'خمسون',
        6 => 'ستون',
        7 => 'سبعون',
        8 => 'ثمانون',
        9 => 'تسعون',
    ];

    private const HUNDREDS = [
        1 => 'مائة',
        2 => 'مائتان',
        3 => 'ثلاثمائة',
        4 => 'أربعمائة',
        5 => 'خمسمائة',
        6 => 'ستمائة',
        7 => 'سبعمائة',
        8 => 'ثمانمائة',
        9 => 'تسعمائة',
    ];

    private const THOUSAND = [
        1 => 'ألف',
        2 => 'ألفان',
        'plural' => 'آلاف',
    ];

    private const MILLION = [
        1 => 'مليون',
        2 => 'مليونان',
        'plural' => 'ملايين',
    ];

    private const BILLION = [
        1 => 'مليار',
        2 => 'ملياران',
        'plural' => 'مليارات',
    ];

    private const TRILLION = [
        1 => 'تريليون',
        2 => 'تريليونان',
        'plural' => 'تريليونات',
    ];
}
