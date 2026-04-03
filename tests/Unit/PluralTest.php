<?php

declare(strict_types=1);

use DigitalTunnel\ArabicToolkit\Facades\ArabicToolkit;
use DigitalTunnel\ArabicToolkit\Support\ArabicPlural;

it('returns singular for count 1', function () {
    expect(ArabicPlural::pluralize(1, 'ملف', 'ملفان', 'ملفات'))->toBe('ملف');
});

it('returns dual for count 2', function () {
    expect(ArabicPlural::pluralize(2, 'ملف', 'ملفان', 'ملفات'))->toBe('ملفان');
});

it('returns plural with number for 3-10', function () {
    $result = ArabicPlural::pluralize(5, 'ملف', 'ملفان', 'ملفات');
    expect($result)->toBe('٥ ملفات');
});

it('returns singular with number for 11+', function () {
    $result = ArabicPlural::pluralize(15, 'ملف', 'ملفان', 'ملفات');
    expect($result)->toBe('١٥ ملف');
});

it('returns plural for zero', function () {
    $result = ArabicPlural::pluralize(0, 'ملف', 'ملفان', 'ملفات');
    expect($result)->toBe('٠ ملفات');
});

it('returns correct form without number', function () {
    expect(ArabicPlural::form(1, 'ملف', 'ملفان', 'ملفات'))->toBe('ملف');
    expect(ArabicPlural::form(2, 'ملف', 'ملفان', 'ملفات'))->toBe('ملفان');
    expect(ArabicPlural::form(5, 'ملف', 'ملفان', 'ملفات'))->toBe('ملفات');
    expect(ArabicPlural::form(20, 'ملف', 'ملفان', 'ملفات'))->toBe('ملف');
});

it('works through the facade', function () {
    expect(ArabicToolkit::pluralize(5, 'رسالة', 'رسالتان', 'رسائل'))->toBe('٥ رسائل');
});
