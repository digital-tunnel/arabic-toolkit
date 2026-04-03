<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Support;

final class GenderDetector
{
    /**
     * Detect the likely gender of an Arabic name.
     *
     * @return 'male'|'female'|'unisex'
     */
    public static function detect(string $name): string
    {
        $name = trim($name);

        if ($name === '') {
            return 'unisex';
        }

        // Strip "ال" prefix if present
        if (mb_strlen($name) > 2 && mb_substr($name, 0, 2) === "\u{0627}\u{0644}") {
            $name = mb_substr($name, 2);
        }

        // Layer 1: Dictionary lookup
        if (isset(self::KNOWN_MALE[$name])) {
            return 'male';
        }

        if (isset(self::KNOWN_FEMALE[$name])) {
            return 'female';
        }

        if (isset(self::KNOWN_UNISEX[$name])) {
            return 'unisex';
        }

        // Layer 2: Morphological rules
        $lastChar = mb_substr($name, -1);

        // Ta marbuta (ة) ending → very likely female
        if ($lastChar === "\u{0629}") {
            return 'female';
        }

        // Alef maqsura (ى) ending → likely female (سلمى، ليلى، هدى)
        if ($lastChar === "\u{0649}") {
            return 'female';
        }

        // اء ending (hamza after alef) → likely female (أسماء، شيماء، زهراء)
        if (mb_strlen($name) >= 2 && mb_substr($name, -2) === "\u{0627}\u{0621}") {
            return 'female';
        }

        // Default to male (most Arabic names without feminine markers are male)
        return 'male';
    }

    private const KNOWN_MALE = [
        'محمد' => true, 'أحمد' => true, 'علي' => true, 'عمر' => true,
        'حسن' => true, 'حسين' => true, 'خالد' => true, 'يوسف' => true,
        'إبراهيم' => true, 'حسام' => true, 'محمود' => true, 'مصطفى' => true,
        'طارق' => true, 'عبدالله' => true, 'سعيد' => true, 'سعد' => true,
        'فهد' => true, 'سلطان' => true, 'فيصل' => true, 'ناصر' => true,
        'وليد' => true, 'ياسر' => true, 'كريم' => true, 'بلال' => true,
        'عمرو' => true, 'شريف' => true, 'هشام' => true, 'أنس' => true,
        'حمزة' => true, 'آدم' => true, 'زياد' => true, 'رامي' => true,
        'تامر' => true, 'باسم' => true, 'ماجد' => true, 'سامي' => true,
        'هاني' => true, 'نبيل' => true, 'وائل' => true, 'أشرف' => true,
        'صالح' => true, 'جمال' => true, 'عادل' => true, 'أيمن' => true,
        'عماد' => true, 'رضا' => true, 'سيف' => true, 'بدر' => true,
        'مراد' => true, 'معاذ' => true, 'يحيى' => true, 'هادي' => true,
    ];

    private const KNOWN_FEMALE = [
        'فاطمة' => true, 'عائشة' => true, 'مريم' => true, 'سارة' => true,
        'نور' => true, 'هالة' => true, 'منى' => true, 'دينا' => true,
        'ريم' => true, 'ياسمين' => true, 'زينب' => true, 'خديجة' => true,
        'رنا' => true, 'يارا' => true, 'ندى' => true, 'ليلى' => true,
        'سلمى' => true, 'أمل' => true, 'إيمان' => true, 'هبة' => true,
        'دعاء' => true, 'رحاب' => true, 'سمر' => true, 'رشا' => true,
        'غادة' => true, 'وفاء' => true, 'داليا' => true, 'رانيا' => true,
        'مها' => true, 'ملك' => true, 'جنى' => true, 'لمى' => true,
        'مي' => true, 'هند' => true, 'فرح' => true, 'حنان' => true,
        'سناء' => true, 'صفاء' => true, 'نادية' => true, 'لبنى' => true,
        'آلاء' => true, 'إسراء' => true, 'نهى' => true, 'هدى' => true,
    ];

    private const KNOWN_UNISEX = [
        'نور' => true, 'إحسان' => true, 'إسلام' => true, 'جهاد' => true,
        'وسام' => true, 'نسيم' => true, 'فداء' => true, 'عصمت' => true,
        'هيام' => true, 'صباح' => true, 'ضحى' => true, 'شفاء' => true,
    ];
}
