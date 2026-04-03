<?php

declare(strict_types=1);

namespace DigitalTunnel\ArabicToolkit\Tests;

use DigitalTunnel\ArabicToolkit\Providers\ArabicToolkitServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [ArabicToolkitServiceProvider::class];
    }
}
