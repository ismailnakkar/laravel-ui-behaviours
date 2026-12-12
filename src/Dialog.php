<?php

declare(strict_types=1);

namespace UiBehaviours;

use Illuminate\Support\Facades\Request;

/**
 * A native `<dialog>`'s ids, as `<x-ui-behaviours::dialog>` prints them and a `data-show-modal` opener names them, and
 * whether a form in it was just refused, read back from the old input `<x-ui-behaviours::dialog-field>` sent.
 */
final class Dialog
{
    /** The hidden field naming the dialog a form sits in, flashed back with the old input of a refused submit. */
    public const string FIELD = '_dialog';

    private const string ID_PREFIX = 'modal-';

    private const string TITLE_ID_PREFIX = 'modal-title-';

    /** The dialog element's id, which an opener's `data-show-modal` names. */
    public static function id(string $dialog): string
    {
        return self::ID_PREFIX . $dialog;
    }

    /** The title's id, which the dialog's `aria-labelledby` names. */
    public static function titleId(string $dialog): string
    {
        return self::TITLE_ID_PREFIX . $dialog;
    }

    /**
     * Whether the submit just refused came from a form in this dialog: its dialog-field is in the old input. Anything
     * but that exact string (none, another dialog's, an array posted under the name) is no.
     */
    public static function reopened(string $dialog): bool
    {
        return Request::old(self::FIELD) === $dialog;
    }
}
