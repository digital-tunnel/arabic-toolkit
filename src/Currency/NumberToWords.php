<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Currency;

final class NumberToWords
{
    public static function convert(int $number): string
    {
        if ($number === 0) {
            return 'Zero';
        }

        if ($number < 0) {
            return 'Negative '.self::convert(abs($number));
        }

        return ucfirst(trim(self::convertChunk($number)));
    }

    private static function convertChunk(int $number): string
    {
        if ($number === 0) {
            return '';
        }

        foreach (self::SCALES as $scaleIndex => $scaleName) {
            $divisor = 1000 ** $scaleIndex;

            if ($number >= $divisor) {
                $quotient = intdiv($number, $divisor);
                $remainder = $number % $divisor;

                $result = self::convertChunk($quotient).' '.$scaleName;

                if ($remainder > 0) {
                    $result .= ' '.self::convertChunk($remainder);
                }

                return $result;
            }
        }

        if ($number >= 100) {
            $hundreds = intdiv($number, 100);
            $remainder = $number % 100;

            $result = self::ONES[$hundreds].' Hundred';

            if ($remainder > 0) {
                $result .= ' '.self::convertBelow100($remainder);
            }

            return $result;
        }

        return self::convertBelow100($number);
    }

    private static function convertBelow100(int $number): string
    {
        if ($number <= 19) {
            return self::ONES[$number];
        }

        $tensDigit = intdiv($number, 10);
        $onesDigit = $number % 10;

        $result = self::TENS[$tensDigit];

        if ($onesDigit > 0) {
            $result .= '-'.self::ONES[$onesDigit];
        }

        return $result;
    }

    private const ONES = [
        1 => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
    ];

    private const TENS = [
        2 => 'Twenty',
        3 => 'Thirty',
        4 => 'Forty',
        5 => 'Fifty',
        6 => 'Sixty',
        7 => 'Seventy',
        8 => 'Eighty',
        9 => 'Ninety',
    ];

    private const SCALES = [
        4 => 'Trillion',
        3 => 'Billion',
        2 => 'Million',
        1 => 'Thousand',
    ];
}
