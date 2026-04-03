<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Transliteration;

use DigitalTunnel\ArabicToolkit\Contracts\TransliteratorInterface;

final class ArabicTransliterator implements TransliteratorInterface
{
    private const COMPOUND_PREFIXES = [
        "\u{0639}\u{0628}\u{062F}" => '', // عبد — join with next word, lookup as one
    ];

    private const PARTICLE_WORDS = [
        "\u{0628}\u{0646}" => 'Bin',  // بن
        "\u{0627}\u{0628}\u{0646}" => 'Ibn',  // ابن
        "\u{0623}\u{0628}\u{0648}" => 'Abu',  // أبو
        "\u{0627}\u{0628}\u{0648}" => 'Abu',  // ابو
        "\u{0623}\u{0645}" => 'Um',   // أم
    ];

    /**
     * Arabic vowel letters — these don't need a vowel inserted after them.
     */
    private const VOWEL_LETTERS = [
        "\u{0627}", // ا alif
        "\u{0623}", // أ
        "\u{0625}", // إ
        "\u{0622}", // آ
        "\u{0648}", // و waw
        "\u{064A}", // ي ya
        "\u{0649}", // ى alif maqsura
        "\u{0629}", // ة ta marbuta
    ];

    /**
     * Letters that prefer 'i' as the following vowel in names.
     */
    private const PREFER_I_VOWEL = [
        "\u{0634}", // ش shin
        "\u{0647}", // ه ha
    ];

    /**
     * Letters that prefer 'ou' as the following vowel in names.
     */
    private const PREFER_U_VOWEL = [
        "\u{0645}", // م mim (in some patterns)
    ];

    public function __construct(
        private readonly string $defaultDialect = 'egyptian',
        private readonly bool $capitalize = true,
    ) {}

    public function transliterate(string $arabic, ?string $dialect = null): string
    {
        $arabic = trim($arabic);

        if ($arabic === '') {
            return '';
        }

        $dialect ??= $this->defaultDialect;
        $normalized = $this->normalize($arabic);

        $words = preg_split('/\s+/u', $normalized, -1, PREG_SPLIT_NO_EMPTY);

        if ($words === false || $words === []) {
            return '';
        }

        // Pre-process: join compound prefixes (عبد + الله → عبدالله)
        $words = $this->joinCompoundPrefixes($words);

        $result = [];

        foreach ($words as $word) {
            // Check particle words (بن, ابن, أبو, أم)
            if (isset(self::PARTICLE_WORDS[$word])) {
                $result[] = self::PARTICLE_WORDS[$word];

                continue;
            }

            // Try dictionary lookup (exact match, then fuzzy)
            $found = $this->findInDictionary($word);

            if ($found !== null) {
                $result[] = $found;

                continue;
            }

            // Try dictionary lookup with "ال" prefix stripped
            if ($this->startsWithAl($word)) {
                $withoutAl = mb_substr($word, 2);
                $found = $this->findInDictionary($withoutAl);

                if ($found !== null) {
                    $result[] = 'Al '.$found;

                    continue;
                }

                // Fallback: "Al " + smart transliterate the rest (no sun letter assimilation for names)
                $result[] = 'Al '.$this->transliterateWord($withoutAl, $dialect);

                continue;
            }

            // Fallback: smart character-by-character transliteration with vowel insertion
            $result[] = $this->transliterateWord($word, $dialect);
        }

        $output = implode(' ', $result);

        return $this->capitalize ? $this->capitalizeWords($output) : $output;
    }

    private function normalize(string $input): string
    {
        // Remove tatweel/kashida
        $input = str_replace("\u{0640}", '', $input);

        // Strip diacritics except shaddah (we handle shaddah during transliteration)
        foreach (CharacterMap::diacritics() as $diacritic) {
            $input = str_replace($diacritic, '', $input);
        }

        return $input;
    }

    /**
     * Join known compound prefixes with the following word.
     * e.g., ["عبد", "الله"] → ["عبدالله"]
     *
     * @param  list<string>  $words
     * @return list<string>
     */
    private function joinCompoundPrefixes(array $words): array
    {
        $result = [];
        $count = count($words);

        for ($i = 0; $i < $count; $i++) {
            if (isset(self::COMPOUND_PREFIXES[$words[$i]]) && $i + 1 < $count) {
                $joined = $words[$i].$words[$i + 1];

                // If the joined form exists in dictionary, use it
                if (NameDictionary::find($joined) !== null) {
                    $result[] = $joined;
                    $i++; // skip next word

                    continue;
                }
            }

            $result[] = $words[$i];
        }

        return $result;
    }

    /**
     * Look up a word in the dictionary with fuzzy matching for common Arabic typos:
     * - ى (alef maqsura) ↔ ي (ya) at end of word
     * - أ/إ/آ → ا (alef variants at start of word)
     */
    private function findInDictionary(string $word): ?string
    {
        // 1. Exact match
        $found = NameDictionary::find($word);

        if ($found !== null) {
            return $found;
        }

        $lastChar = mb_substr($word, -1);
        $withoutLast = mb_substr($word, 0, -1);

        // 2. Swap ى ↔ ي at end
        if ($lastChar === "\u{0649}") {
            $found = NameDictionary::find($withoutLast."\u{064A}");

            if ($found !== null) {
                return $found;
            }
        } elseif ($lastChar === "\u{064A}") {
            $found = NameDictionary::find($withoutLast."\u{0649}");

            if ($found !== null) {
                return $found;
            }
        }

        // 3. Normalize alef variants at start (أ/إ/آ → ا)
        $firstChar = mb_substr($word, 0, 1);
        $rest = mb_substr($word, 1);
        $alefVariants = ["\u{0623}", "\u{0625}", "\u{0622}", "\u{0627}"];

        if (in_array($firstChar, $alefVariants, true)) {
            foreach ($alefVariants as $variant) {
                if ($variant === $firstChar) {
                    continue;
                }

                $found = NameDictionary::find($variant.$rest);

                if ($found !== null) {
                    return $found;
                }
            }
        }

        return null;
    }

    private function startsWithAl(string $word): bool
    {
        return mb_strlen($word) > 2
            && mb_substr($word, 0, 1) === "\u{0627}"
            && mb_substr($word, 1, 1) === "\u{0644}";
    }

    /**
     * Pure consonants — letters that always need a vowel between them.
     * Excludes vowel/semi-vowel letters (ا أ إ آ و ي ى ة ء ؤ ئ).
     */
    private const CONSONANTS = [
        "\u{0628}", "\u{062A}", "\u{062B}", "\u{062C}", "\u{062D}", "\u{062E}",
        "\u{062F}", "\u{0630}", "\u{0631}", "\u{0632}", "\u{0633}", "\u{0634}",
        "\u{0635}", "\u{0636}", "\u{0637}", "\u{0638}", "\u{0639}", "\u{063A}",
        "\u{0641}", "\u{0642}", "\u{0643}", "\u{0644}", "\u{0645}", "\u{0646}",
        "\u{0647}",
    ];

    /**
     * Smart character-by-character transliteration with vowel insertion.
     *
     * Arabic doesn't write short vowels, so raw mapping produces consonant clusters
     * like "shhry" instead of "Shehri". This method:
     * 1. Maps each Arabic char to its English equivalent
     * 2. Handles و/ي context (consonant vs vowel role)
     * 3. Inserts short vowels between consecutive consonants
     */
    private function transliterateWord(string $word, string $dialect): string
    {
        $map = CharacterMap::for($dialect);
        $chars = mb_str_split($word);
        $len = count($chars);

        // Phase 1: Build segments with context-aware mapping
        $segments = [];

        for ($i = 0; $i < $len; $i++) {
            $char = $chars[$i];

            if ($char === CharacterMap::SHADDAH) {
                if ($segments !== []) {
                    $last = end($segments);
                    $segments[] = $last;
                }

                continue;
            }

            if (in_array($char, CharacterMap::diacritics(), true)) {
                continue;
            }

            // Context-aware mapping for و and ي
            if ($char === "\u{0648}") { // و waw
                $prev = $chars[$i - 1] ?? null;
                $next = $chars[$i + 1] ?? null;
                $prevIsConsonant = $prev !== null && in_array($prev, self::CONSONANTS, true);
                $nextIsConsonant = $next !== null && in_array($next, self::CONSONANTS, true);

                if ($prevIsConsonant && ($nextIsConsonant || $next === null)) {
                    // Between/after consonants → long vowel 'ou'
                    $segments[] = ['text' => 'ou', 'isConsonant' => false, 'char' => $char];
                } else {
                    $segments[] = ['text' => 'w', 'isConsonant' => true, 'char' => $char];
                }

                continue;
            }

            if ($char === "\u{064A}") { // ي ya
                $next = $chars[$i + 1] ?? null;

                if ($next === null || (! isset($map[$next]) && $next !== CharacterMap::SHADDAH)) {
                    // At end of word → 'i' (nisba: شهري→Shehri, حربي→Harbi)
                    $segments[] = ['text' => 'i', 'isConsonant' => false, 'char' => $char];
                } elseif ($i === 0) {
                    // At start → consonant 'y'
                    $segments[] = ['text' => 'y', 'isConsonant' => true, 'char' => $char];
                } else {
                    // Middle → long vowel 'ee'
                    $segments[] = ['text' => 'ee', 'isConsonant' => false, 'char' => $char];
                }

                continue;
            }

            $isConsonant = in_array($char, self::CONSONANTS, true);

            if (isset($map[$char])) {
                $segments[] = ['text' => $map[$char], 'isConsonant' => $isConsonant, 'char' => $char];
            } else {
                $segments[] = ['text' => $char, 'isConsonant' => false, 'char' => $char];
            }
        }

        // Phase 2: Build output with smart vowel insertion between consecutive consonants
        $result = '';
        $segCount = count($segments);

        for ($i = 0; $i < $segCount; $i++) {
            $seg = $segments[$i];
            $result .= $seg['text'];

            if ($i >= $segCount - 1) {
                continue;
            }

            $next = $segments[$i + 1];

            if ($seg['isConsonant'] && $next['isConsonant'] && $seg['text'] !== '' && $next['text'] !== '') {
                $result .= $this->guessVowel($seg['char'], $next['char'], $i, $segCount);
            }
        }

        return $result;
    }

    /**
     * Guess the best short vowel to insert between two Arabic consonants.
     */
    private function guessVowel(string $currentChar, string $nextChar, int $position, int $total): string
    {
        // After ه → 'e' (شهري→Shehri, زهراني→Zahrani)
        if ($currentChar === "\u{0647}") {
            return 'e';
        }

        // After ع (ain) → don't double-insert (ع already maps to 'a')
        if ($currentChar === "\u{0639}") {
            return '';
        }

        // Default: 'a' (fatha — the most common short vowel in Arabic names)
        return 'a';
    }

    private function capitalizeWords(string $text): string
    {
        return mb_convert_case($text, MB_CASE_TITLE, 'UTF-8');
    }
}
