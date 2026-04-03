<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Support;

use DigitalTunnel\ArabicToolkit\Transliteration\ArabicTransliterator;

final class ArabicSlug
{
    public static function generate(string $text, bool $transliterate = false): string
    {
        // Normalize Arabic text
        $text = ArabicText::removeHarakat($text);
        $text = ArabicText::normalizeAlef($text);
        $text = ArabicText::removeTatweel($text);

        // Trim and collapse whitespace
        $text = trim($text);
        $text = (string) preg_replace('/\s+/u', ' ', $text);

        if ($text === '') {
            return '';
        }

        if ($transliterate) {
            $transliterator = new ArabicTransliterator('egyptian', false);
            $text = $transliterator->transliterate($text);
        }

        // Convert to lowercase
        $text = mb_strtolower($text, 'UTF-8');

        // Replace spaces with hyphens
        $text = str_replace(' ', '-', $text);

        // Remove characters that are not Arabic letters, Latin letters, digits, or hyphens
        $text = (string) preg_replace('/[^\x{0600}-\x{06FF}a-z0-9\-]/u', '', $text);

        // Collapse multiple hyphens
        $text = (string) preg_replace('/-+/', '-', $text);

        // Trim hyphens from edges
        return trim($text, '-');
    }
}
