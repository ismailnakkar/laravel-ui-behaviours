<?php

declare(strict_types=1);

namespace UiBehaviours\Tests;

use Orchestra\Testbench\Attributes\WithConfig;
use Orchestra\Testbench\TestCase;
use UiBehaviours\UiBehavioursServiceProvider;

// Blade::render() templates never change on disk, so a cached compile would hide a broken component.
#[WithConfig('view.cache', false)]
abstract class ComponentTestCase extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [UiBehavioursServiceProvider::class];
    }
}
