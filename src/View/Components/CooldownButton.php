<?php

declare(strict_types=1);

namespace UiBehaviours\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use UiBehaviours\DeclaredWait;

/**
 * A submit button shut for a wait on the visitor, its seconds left counted down on it by `DeclaredWait::countdown()`,
 * or shut with its own label while a longer cap holds, the page saying why beside it.
 */
final class CooldownButton extends Component
{
    /**
     * Shut by the page, never opened by a script. autocomplete="off" all the same: Firefox would put back an open state
     * it saved for this button (a countdown that ran out, in another history entry or before a reload) over it.
     */
    private const array SHUT = ['disabled' => true, 'autocomplete' => 'off'];

    /** @var array<mixed> What the button prints before the caller's own attributes, already escaped. */
    public readonly array $defaults;

    /** The words the first paint shows, or null while the button shows its own label. */
    public readonly ?string $waitingLabel;

    /**
     * @param  int  $seconds  The seconds left of the short wait; open at 0 or below.
     * @param  string  $words  The app's countdown words, with `:seconds` for the seconds left.
     * @param  bool  $shut  A longer cap holds: shut with no countdown, whatever `$seconds` says.
     */
    public function __construct(int $seconds, string $words, bool $shut = false)
    {
        $wait = $shut ? self::SHUT : DeclaredWait::countdown($seconds, $words)->getAttributes();

        $this->defaults = ['type' => 'submit', ...$wait];
        $this->waitingLabel = $shut ? null : DeclaredWait::countdownLabel($seconds, $words);
    }

    public function render(): View
    {
        return $this->factory()->make('ui-behaviours::components.cooldown-button');
    }
}
