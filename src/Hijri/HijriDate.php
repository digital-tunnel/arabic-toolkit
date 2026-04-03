<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Hijri;

use DigitalTunnel\ArabicToolkit\Support\ArabicText;

final class HijriDate
{
    public function __construct(
        public readonly int $day,
        public readonly int $month,
        public readonly int $year,
    ) {}

    public static function fromGregorian(int $year, int $month, int $day): self
    {
        return HijriConverter::toHijri($year, $month, $day);
    }

    public static function today(): self
    {
        return self::fromGregorian((int) date('Y'), (int) date('m'), (int) date('d'));
    }

    /**
     * Format the Hijri date.
     *
     * Supported tokens: d (day 01-30), j (day 1-30), m (month 01-12), n (month 1-12),
     * F (month name), Y (year 4-digit)
     */
    public function format(string $format, string $locale = 'en'): string
    {
        $monthName = $locale === 'ar'
            ? self::MONTH_NAMES_AR[$this->month]
            : self::MONTH_NAMES_EN[$this->month];

        $result = str_replace([
            'F',
            'd',
            'j',
            'm',
            'n',
            'Y',
        ], [
            $monthName,
            str_pad((string) $this->day, 2, '0', STR_PAD_LEFT),
            (string) $this->day,
            str_pad((string) $this->month, 2, '0', STR_PAD_LEFT),
            (string) $this->month,
            (string) $this->year,
        ], $format);

        if ($locale === 'ar') {
            $result = ArabicText::toEasternDigits($result);
        }

        return $result;
    }

    public function monthName(string $locale = 'en'): string
    {
        return $locale === 'ar'
            ? self::MONTH_NAMES_AR[$this->month]
            : self::MONTH_NAMES_EN[$this->month];
    }

    public function __toString(): string
    {
        return $this->format('j F Y');
    }

    private const MONTH_NAMES_EN = [
        1 => 'Muharram',
        2 => 'Safar',
        3 => 'Rabi al-Awwal',
        4 => 'Rabi al-Thani',
        5 => 'Jumada al-Ula',
        6 => 'Jumada al-Thani',
        7 => 'Rajab',
        8 => 'Sha\'ban',
        9 => 'Ramadan',
        10 => 'Shawwal',
        11 => 'Dhul Qi\'dah',
        12 => 'Dhul Hijjah',
    ];

    private const MONTH_NAMES_AR = [
        1 => 'محرم',
        2 => 'صفر',
        3 => 'ربيع الأول',
        4 => 'ربيع الثاني',
        5 => 'جمادى الأولى',
        6 => 'جمادى الآخرة',
        7 => 'رجب',
        8 => 'شعبان',
        9 => 'رمضان',
        10 => 'شوال',
        11 => 'ذو القعدة',
        12 => 'ذو الحجة',
    ];
}
