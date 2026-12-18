<?php

declare(strict_types=1);

namespace UiBehaviours\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use UiBehaviours\Tone;

/**
 * A toast of @ismailnakkar/ui-behaviours, in the layout's `<x-ui-behaviours::toasts>` region: its message in the
 * tone's live region, said and slid in by the script, and a close button. The icon and the close button's content are
 * the app's slots.
 */
final class Toast extends Component
{
    /**
     * @param  Tone  $tone  Its accent, its message's live role, and whether it hides by itself (a success or an info).
     * @param  string  $message  The line it says.
     * @param  string  $closeLabel  The close button's name, in the app's words.
     */
    public function __construct(
        public readonly Tone $tone,
        public readonly string $message,
        public readonly string $closeLabel,
    ) {}

    public function render(): View
    {
        return $this->factory()->make('ui-behaviours::components.toast');
    }
}
