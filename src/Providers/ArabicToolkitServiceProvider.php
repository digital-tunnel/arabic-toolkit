<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Providers;

use DigitalTunnel\ArabicToolkit\ArabicToolkit;
use DigitalTunnel\ArabicToolkit\Currency\MoneyToWords;
use DigitalTunnel\ArabicToolkit\Transliteration\ArabicTransliterator;
use Illuminate\Support\ServiceProvider;

class ArabicToolkitServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/arabic-toolkit.php', 'arabic-toolkit');

        $this->app->singleton(ArabicToolkit::class, function () {
            return new ArabicToolkit(
                new ArabicTransliterator(
                    config('arabic-toolkit.dialect', 'egyptian'),
                    config('arabic-toolkit.capitalize', true),
                ),
                new MoneyToWords,
            );
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/arabic-toolkit.php' => config_path('arabic-toolkit.php'),
            ], 'arabic-toolkit-config');
        }
    }
}
