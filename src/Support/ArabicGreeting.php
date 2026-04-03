<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Support;

final class ArabicGreeting
{
    /**
     * Generate a time-aware Arabic greeting.
     */
    public static function greeting(string $name, ?string $gender = null, ?int $hour = null): string
    {
        $gender ??= GenderDetector::detect($name);
        $hour ??= (int) date('H');

        if ($hour >= 5 && $hour < 12) {
            return "صباح الخير يا {$name}";
        }

        return "مساء الخير يا {$name}";
    }

    /**
     * Generate a formal Arabic salutation for letters/emails.
     */
    public static function salutation(string $name, ?string $gender = null): string
    {
        $gender ??= GenderDetector::detect($name);

        if ($gender === 'female') {
            return "السيدة {$name} المحترمة";
        }

        return "السيد {$name} المحترم";
    }

    /**
     * Generate a welcome message.
     */
    public static function welcome(string $name, ?string $gender = null): string
    {
        $gender ??= GenderDetector::detect($name);

        if ($gender === 'female') {
            return "أهلاً بكِ يا {$name}";
        }

        return "أهلاً بك يا {$name}";
    }
}
