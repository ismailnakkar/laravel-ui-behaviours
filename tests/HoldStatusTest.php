<?php

declare(strict_types=1);

namespace UiBehaviours\Tests;

use Illuminate\Support\Facades\Blade;

final class HoldStatusTest extends ComponentTestCase
{
    public function test_it_takes_the_apps_own_class_for_hiding_it(): void
    {
        $this->assertSame(
            '<p role="status" data-hold-status class="sr-only"></p>',
            Blade::render('<x-ui-behaviours::hold-status class="sr-only" />'),
        );
    }
}
