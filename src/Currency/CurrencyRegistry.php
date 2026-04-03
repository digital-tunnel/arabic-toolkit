<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Currency;

use InvalidArgumentException;

final class CurrencyRegistry
{
    /**
     * @return array{
     *     main_singular: string,
     *     main_plural: string,
     *     fractional_singular: string,
     *     fractional_plural: string,
     *     decimal_places: int,
     *     main_singular_ar: string,
     *     main_dual_ar: string,
     *     main_plural_ar: string,
     *     fractional_singular_ar: string,
     *     fractional_dual_ar: string,
     *     fractional_plural_ar: string,
     * }
     */
    public static function get(string $code): array
    {
        $code = strtoupper($code);

        return self::CURRENCIES[$code]
            ?? throw new InvalidArgumentException("Unsupported currency: {$code}");
    }

    public static function has(string $code): bool
    {
        return isset(self::CURRENCIES[strtoupper($code)]);
    }

    /** @return list<string> */
    public static function supported(): array
    {
        return array_keys(self::CURRENCIES);
    }

    private const CURRENCIES = [
        'EGP' => [
            'main_singular' => 'Egyptian Pound',
            'main_plural' => 'Egyptian Pounds',
            'fractional_singular' => 'Piastre',
            'fractional_plural' => 'Piastres',
            'decimal_places' => 2,
            'main_singular_ar' => 'جنيه مصري',
            'main_dual_ar' => 'جنيهان مصريان',
            'main_plural_ar' => 'جنيهات مصرية',
            'fractional_singular_ar' => 'قرش',
            'fractional_dual_ar' => 'قرشان',
            'fractional_plural_ar' => 'قروش',
        ],
        'SAR' => [
            'main_singular' => 'Saudi Riyal',
            'main_plural' => 'Saudi Riyals',
            'fractional_singular' => 'Halala',
            'fractional_plural' => 'Halalas',
            'decimal_places' => 2,
            'main_singular_ar' => 'ريال سعودي',
            'main_dual_ar' => 'ريالان سعوديان',
            'main_plural_ar' => 'ريالات سعودية',
            'fractional_singular_ar' => 'هللة',
            'fractional_dual_ar' => 'هللتان',
            'fractional_plural_ar' => 'هللات',
        ],
        'AED' => [
            'main_singular' => 'UAE Dirham',
            'main_plural' => 'UAE Dirhams',
            'fractional_singular' => 'Fils',
            'fractional_plural' => 'Fils',
            'decimal_places' => 2,
            'main_singular_ar' => 'درهم إماراتي',
            'main_dual_ar' => 'درهمان إماراتيان',
            'main_plural_ar' => 'دراهم إماراتية',
            'fractional_singular_ar' => 'فلس',
            'fractional_dual_ar' => 'فلسان',
            'fractional_plural_ar' => 'فلوس',
        ],
        'USD' => [
            'main_singular' => 'US Dollar',
            'main_plural' => 'US Dollars',
            'fractional_singular' => 'Cent',
            'fractional_plural' => 'Cents',
            'decimal_places' => 2,
            'main_singular_ar' => 'دولار أمريكي',
            'main_dual_ar' => 'دولاران أمريكيان',
            'main_plural_ar' => 'دولارات أمريكية',
            'fractional_singular_ar' => 'سنت',
            'fractional_dual_ar' => 'سنتان',
            'fractional_plural_ar' => 'سنتات',
        ],
        'EUR' => [
            'main_singular' => 'Euro',
            'main_plural' => 'Euros',
            'fractional_singular' => 'Cent',
            'fractional_plural' => 'Cents',
            'decimal_places' => 2,
            'main_singular_ar' => 'يورو',
            'main_dual_ar' => 'يوروان',
            'main_plural_ar' => 'يوروات',
            'fractional_singular_ar' => 'سنت',
            'fractional_dual_ar' => 'سنتان',
            'fractional_plural_ar' => 'سنتات',
        ],
        'GBP' => [
            'main_singular' => 'British Pound',
            'main_plural' => 'British Pounds',
            'fractional_singular' => 'Penny',
            'fractional_plural' => 'Pence',
            'decimal_places' => 2,
            'main_singular_ar' => 'جنيه إسترليني',
            'main_dual_ar' => 'جنيهان إسترلينيان',
            'main_plural_ar' => 'جنيهات إسترلينية',
            'fractional_singular_ar' => 'بنس',
            'fractional_dual_ar' => 'بنسان',
            'fractional_plural_ar' => 'بنسات',
        ],
        'KWD' => [
            'main_singular' => 'Kuwaiti Dinar',
            'main_plural' => 'Kuwaiti Dinars',
            'fractional_singular' => 'Fils',
            'fractional_plural' => 'Fils',
            'decimal_places' => 3,
            'main_singular_ar' => 'دينار كويتي',
            'main_dual_ar' => 'ديناران كويتيان',
            'main_plural_ar' => 'دنانير كويتية',
            'fractional_singular_ar' => 'فلس',
            'fractional_dual_ar' => 'فلسان',
            'fractional_plural_ar' => 'فلوس',
        ],
        'QAR' => [
            'main_singular' => 'Qatari Riyal',
            'main_plural' => 'Qatari Riyals',
            'fractional_singular' => 'Dirham',
            'fractional_plural' => 'Dirhams',
            'decimal_places' => 2,
            'main_singular_ar' => 'ريال قطري',
            'main_dual_ar' => 'ريالان قطريان',
            'main_plural_ar' => 'ريالات قطرية',
            'fractional_singular_ar' => 'درهم',
            'fractional_dual_ar' => 'درهمان',
            'fractional_plural_ar' => 'دراهم',
        ],
        'BHD' => [
            'main_singular' => 'Bahraini Dinar',
            'main_plural' => 'Bahraini Dinars',
            'fractional_singular' => 'Fils',
            'fractional_plural' => 'Fils',
            'decimal_places' => 3,
            'main_singular_ar' => 'دينار بحريني',
            'main_dual_ar' => 'ديناران بحرينيان',
            'main_plural_ar' => 'دنانير بحرينية',
            'fractional_singular_ar' => 'فلس',
            'fractional_dual_ar' => 'فلسان',
            'fractional_plural_ar' => 'فلوس',
        ],
        'OMR' => [
            'main_singular' => 'Omani Rial',
            'main_plural' => 'Omani Rials',
            'fractional_singular' => 'Baisa',
            'fractional_plural' => 'Baisas',
            'decimal_places' => 3,
            'main_singular_ar' => 'ريال عماني',
            'main_dual_ar' => 'ريالان عمانيان',
            'main_plural_ar' => 'ريالات عمانية',
            'fractional_singular_ar' => 'بيسة',
            'fractional_dual_ar' => 'بيستان',
            'fractional_plural_ar' => 'بيسات',
        ],
        'JOD' => [
            'main_singular' => 'Jordanian Dinar',
            'main_plural' => 'Jordanian Dinars',
            'fractional_singular' => 'Fils',
            'fractional_plural' => 'Fils',
            'decimal_places' => 3,
            'main_singular_ar' => 'دينار أردني',
            'main_dual_ar' => 'ديناران أردنيان',
            'main_plural_ar' => 'دنانير أردنية',
            'fractional_singular_ar' => 'فلس',
            'fractional_dual_ar' => 'فلسان',
            'fractional_plural_ar' => 'فلوس',
        ],
        'LBP' => [
            'main_singular' => 'Lebanese Pound',
            'main_plural' => 'Lebanese Pounds',
            'fractional_singular' => 'Piastre',
            'fractional_plural' => 'Piastres',
            'decimal_places' => 2,
            'main_singular_ar' => 'ليرة لبنانية',
            'main_dual_ar' => 'ليرتان لبنانيتان',
            'main_plural_ar' => 'ليرات لبنانية',
            'fractional_singular_ar' => 'قرش',
            'fractional_dual_ar' => 'قرشان',
            'fractional_plural_ar' => 'قروش',
        ],
    ];

    /**
     * Get the Arabic currency name with proper grammar (singular/dual/plural).
     */
    public static function arabicName(string $code, int $amount, string $type = 'main'): string
    {
        $info = self::get($code);

        if ($amount === 1) {
            return $info[$type.'_singular_ar'];
        }

        if ($amount === 2) {
            return $info[$type.'_dual_ar'];
        }

        if ($amount >= 3 && $amount <= 10) {
            return $info[$type.'_plural_ar'];
        }

        return $info[$type.'_singular_ar'];
    }
}
