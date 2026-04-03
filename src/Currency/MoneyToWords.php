<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Currency;

use DigitalTunnel\ArabicToolkit\Contracts\MoneyConverterInterface;

final class MoneyToWords implements MoneyConverterInterface
{
    public function toWords(
        float|int $amount,
        string $currency,
        bool $appendOnly = false,
        string $locale = 'en',
    ): string {
        $currencyInfo = CurrencyRegistry::get($currency);
        $decimalPlaces = $currencyInfo['decimal_places'];

        $prefix = '';

        if ($amount < 0) {
            $prefix = $locale === 'ar' ? 'سالب ' : 'Negative ';
            $amount = abs($amount);
        }

        $factor = 10 ** $decimalPlaces;
        $totalSubunits = (int) round($amount * $factor);
        $mainUnits = intdiv($totalSubunits, $factor);
        $fractionalUnits = $totalSubunits % $factor;

        if ($locale === 'ar') {
            return $prefix.$this->toWordsArabic($mainUnits, $fractionalUnits, $currency, $currencyInfo, $appendOnly);
        }

        return $prefix.$this->toWordsEnglish($mainUnits, $fractionalUnits, $currencyInfo, $appendOnly);
    }

    /**
     * @param  array<string, mixed>  $currencyInfo
     */
    private function toWordsEnglish(int $mainUnits, int $fractionalUnits, array $currencyInfo, bool $appendOnly): string
    {
        $parts = [];

        if ($mainUnits > 0 || $fractionalUnits === 0) {
            $mainWord = NumberToWords::convert($mainUnits);
            $mainCurrency = $mainUnits === 1
                ? $currencyInfo['main_singular']
                : $currencyInfo['main_plural'];
            $parts[] = "{$mainWord} {$mainCurrency}";
        }

        if ($fractionalUnits > 0) {
            $fracWord = NumberToWords::convert($fractionalUnits);
            $fracCurrency = $fractionalUnits === 1
                ? $currencyInfo['fractional_singular']
                : $currencyInfo['fractional_plural'];
            $parts[] = "{$fracWord} {$fracCurrency}";
        }

        $result = implode(' and ', $parts);

        if ($appendOnly) {
            $result .= ' Only';
        }

        return $result;
    }

    /**
     * @param  array<string, mixed>  $currencyInfo
     */
    private function toWordsArabic(int $mainUnits, int $fractionalUnits, string $currencyCode, array $currencyInfo, bool $appendOnly): string
    {
        $parts = [];

        if ($mainUnits > 0 || $fractionalUnits === 0) {
            $mainWord = NumberToWordsArabic::convert($mainUnits);
            $mainCurrency = CurrencyRegistry::arabicName($currencyCode, $mainUnits, 'main');
            $parts[] = "{$mainWord} {$mainCurrency}";
        }

        if ($fractionalUnits > 0) {
            $fracWord = NumberToWordsArabic::convert($fractionalUnits);
            $fracCurrency = CurrencyRegistry::arabicName($currencyCode, $fractionalUnits, 'fractional');
            $parts[] = "{$fracWord} {$fracCurrency}";
        }

        $result = implode(' و', $parts);

        if ($appendOnly) {
            $result .= ' فقط';
        }

        return $result;
    }
}
