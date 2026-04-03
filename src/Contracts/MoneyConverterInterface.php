<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Contracts;

interface MoneyConverterInterface
{
    public function toWords(float|int $amount, string $currency): string;
}
