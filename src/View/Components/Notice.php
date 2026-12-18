<?php

declare(strict_types=1);

namespace UiBehaviours\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use UiBehaviours\Tone;

/**
 * An inline notice of @ismailnakkar/ui-behaviours' notice.css: a lasting state or requirement beside what it concerns,
 * its copy the slot, with the app's icon and the fix as an action, both optional slots.
 */
final class Notice extends Component
{
    /** @param  Tone  $tone  Its accent. */
    public function __construct(public readonly Tone $tone) {}

    public function render(): View
    {
        return $this->factory()->make('ui-behaviours::components.notice');
    }
}
