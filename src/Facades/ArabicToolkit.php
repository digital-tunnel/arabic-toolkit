<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Facades;

use DigitalTunnel\ArabicToolkit\Hijri\HijriDate;
use Illuminate\Support\Facades\Facade;

/**
 * @method static string transliterate(string $arabic, ?string $dialect = null)
 * @method static string moneyToWords(float|int $amount, ?string $currency = null, bool $appendOnly = false, ?string $locale = null)
 * @method static string removeHarakat(string $text)
 * @method static string normalizeAlef(string $text)
 * @method static string toEasternDigits(string $text)
 * @method static string toWesternDigits(string $text)
 * @method static bool isArabic(string $text)
 * @method static string removeTatweel(string $text)
 * @method static string normalizeForSearch(string $text)
 * @method static string normalizeTaMarbuta(string $text)
 * @method static string normalizeYaMaqsura(string $text)
 * @method static string slug(string $text, bool $transliterate = false)
 * @method static string pluralize(int $count, string $singular, string $dual, string $plural)
 * @method static string pluralForm(int $count, string $singular, string $dual, string $plural)
 * @method static HijriDate toHijri(string $date)
 * @method static array fromHijri(int $day, int $month, int $year)
 * @method static HijriDate hijriToday()
 * @method static string detectGender(string $name)
 * @method static string formatNumber(float|int $number, int $decimals = 2)
 * @method static string formatPercentage(float $value, int $decimals = 1)
 * @method static string ordinal(int $number, string $gender = 'male')
 * @method static string fixKeyboard(string $text, ?string $direction = null)
 * @method static array searchVariants(string $text)
 * @method static string bidi(string $text)
 * @method static string textDirection(string $text)
 * @method static string greeting(string $name, ?string $gender = null)
 * @method static string salutation(string $name, ?string $gender = null)
 * @method static string welcome(string $name, ?string $gender = null)
 *
 * @see \DigitalTunnel\ArabicToolkit\ArabicToolkit
 */
class ArabicToolkit extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \DigitalTunnel\ArabicToolkit\ArabicToolkit::class;
    }
}
