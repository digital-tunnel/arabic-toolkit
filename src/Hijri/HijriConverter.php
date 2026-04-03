<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Hijri;

final class HijriConverter
{
    /**
     * Convert Gregorian date to Hijri using the Kuwaiti algorithm.
     */
    public static function toHijri(int $year, int $month, int $day): HijriDate
    {
        $jd = self::gregorianToJulianDay($year, $month, $day);

        $l = $jd - 1948440 + 10632;
        $n = intdiv($l - 1, 10631);
        $l = $l - 10631 * $n + 354;

        $j = intdiv(10985 - $l, 5316) * intdiv(50 * $l, 17719)
            + intdiv($l, 5670) * intdiv(43 * $l, 15238);
        $l = $l - intdiv(30 - $j, 15) * intdiv(17719 * $j, 50)
            - intdiv($j, 16) * intdiv(15238 * $j, 43) + 29;

        $hijriMonth = intdiv(24 * $l, 709);
        $hijriDay = $l - intdiv(709 * $hijriMonth, 24);
        $hijriYear = 30 * $n + $j - 30;

        return new HijriDate($hijriDay, $hijriMonth, $hijriYear);
    }

    /**
     * Convert Hijri date to Gregorian.
     *
     * @return array{year: int, month: int, day: int}
     */
    public static function toGregorian(int $hijriYear, int $hijriMonth, int $hijriDay): array
    {
        $jd = intdiv(11 * $hijriYear + 3, 30) + 354 * $hijriYear + 30 * $hijriMonth
            - intdiv($hijriMonth - 1, 2) + $hijriDay + 1948440 - 385;

        return self::julianDayToGregorian($jd);
    }

    private static function gregorianToJulianDay(int $year, int $month, int $day): int
    {
        if ($month <= 2) {
            $year--;
            $month += 12;
        }

        $a = intdiv($year, 100);
        $b = 2 - $a + intdiv($a, 4);

        return (int) floor(365.25 * ($year + 4716)) + (int) floor(30.6001 * ($month + 1)) + $day + $b - 1524;
    }

    /**
     * @return array{year: int, month: int, day: int}
     */
    private static function julianDayToGregorian(int $jd): array
    {
        $l = $jd + 68569;
        $n = intdiv(4 * $l, 146097);
        $l = $l - intdiv(146097 * $n + 3, 4);
        $i = intdiv(4000 * ($l + 1), 1461001);
        $l = $l - intdiv(1461 * $i, 4) + 31;
        $j = intdiv(80 * $l, 2447);

        $day = $l - intdiv(2447 * $j, 80);
        $l = intdiv($j, 11);
        $month = $j + 2 - 12 * $l;
        $year = 100 * ($n - 49) + $i + $l;

        return ['year' => $year, 'month' => $month, 'day' => $day];
    }
}
