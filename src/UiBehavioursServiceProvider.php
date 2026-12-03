<?php

declare(strict_types=1);

namespace UiBehaviours;

use Illuminate\Support\ServiceProvider;

/** @internal */
final class UiBehavioursServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'ui-behaviours');
    }
}
