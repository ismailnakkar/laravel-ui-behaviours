<?php

declare(strict_types=1);

namespace UiBehaviours;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

/** @internal */
final class UiBehavioursServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'ui-behaviours');
        Blade::componentNamespace('UiBehaviours\\View\\Components', 'ui-behaviours');
    }
}
