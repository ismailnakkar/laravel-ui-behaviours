<?php

declare(strict_types=1);

namespace UiBehaviours\Tests;

use PHPUnit\Framework\TestCase;
use UiBehaviours\Tone;

final class ToneTest extends TestCase
{
    /** The values @ismailnakkar/ui-behaviours reads from `data-tone`, frozen as the markup is. */
    public function test_its_values(): void
    {
        $this->assertSame(['info', 'success', 'warning', 'danger'], array_column(Tone::cases(), 'value'));
    }

    public function test_only_a_danger_interrupts(): void
    {
        $this->assertSame(
            ['info' => 'status', 'success' => 'status', 'warning' => 'status', 'danger' => 'alert'],
            array_combine(array_column(Tone::cases(), 'value'), array_map(static fn (Tone $tone): string => $tone->role(), Tone::cases())),
        );
    }
}
