<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Contracts;

interface TransliteratorInterface
{
    public function transliterate(string $arabic, ?string $dialect = null): string;
}
