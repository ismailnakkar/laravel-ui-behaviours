<?php

declare(strict_types=1);

namespace UiBehaviours\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use UiBehaviours\Tone;

/**
 * A tone's toast template of @ismailnakkar/ui-behaviours, in the layout's `<x-ui-behaviours::toasts>` region: the toast
 * its `toast(tone, message)` clones for a script's words, printed as `<x-ui-behaviours::toast>` prints one, its message
 * empty. The icon and the close button's content are the app's slots.
 */
final class ToastTemplate extends Component
{
    /**
     * @param  Tone  $tone  The tone a script names to show this toast.
     * @param  string  $closeLabel  The close button's name, in the app's words.
     */
    public function __construct(
        public readonly Tone $tone,
        public readonly string $closeLabel,
    ) {}

    public function render(): View
    {
        return $this->factory()->make('ui-behaviours::components.toast-template');
    }
}
