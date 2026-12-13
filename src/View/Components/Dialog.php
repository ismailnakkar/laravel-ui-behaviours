<?php

declare(strict_types=1);

namespace UiBehaviours\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use UiBehaviours\Dialog as DialogIds;

/**
 * A native `<dialog>` that ui-behaviours opens and closes: its id the one an opener's `data-show-modal` names, labelled
 * by its `<x-ui-behaviours::dialog-title>`, closed by a backdrop click, and opened on load when asked or when a form in
 * it was just refused. Its layout is the slot, the app's own markup.
 */
final class Dialog extends Component
{
    /** The native light-dismiss value: a backdrop click closes the dialog. */
    private const string CLOSED_BY_ANY = 'any';

    private const string TITLE_ID_PREFIX = 'modal-title-';

    /** The title's id, which `<x-ui-behaviours::dialog-title>` reads from here with `@aware`. */
    public readonly string $titleId;

    /** @var array<string, string|bool> What the dialog prints before the caller's own attributes, which replace them. */
    public readonly array $defaults;

    /**
     * @param  string  $id  The dialog's name: it prints as `Dialog::id($id)`, and a dialog-field in it names it.
     * @param  bool  $openOnLoad  Open it on load (a one-time result); it opens anyway when a form in it was refused.
     */
    public function __construct(string $id, bool $openOnLoad = false)
    {
        $this->titleId = self::TITLE_ID_PREFIX . $id;
        $this->defaults = [
            'id'                => DialogIds::id($id),
            'aria-labelledby'   => $this->titleId,
            'closedby'          => self::CLOSED_BY_ANY,
            'data-open-on-load' => $openOnLoad || DialogIds::reopened($id),
        ];
    }

    public function render(): View
    {
        return $this->factory()->make('ui-behaviours::components.dialog');
    }
}
