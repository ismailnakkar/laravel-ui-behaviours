<?php

declare(strict_types=1);

namespace UiBehaviours;

use Illuminate\View\ComponentAttributeBag;

/**
 * A declared wait of @ismailnakkar/ui-behaviours' hold protocol: a button printed shut and naming the scripts it waits
 * for before its first press, which claim their names and let go when done.
 */
final class DeclaredWait
{
    /** One space between names: the protocol reads `data-wait-for` as a space-separated list. */
    private const string SEPARATOR = ' ';

    /**
     * `disabled autocomplete="off" data-wait-for="…"` for the given waits, each once and in order; nothing when there
     * is nothing to wait for.
     */
    public static function attributes(string ...$waits): ComponentAttributeBag
    {
        if ($waits === []) {
            return new ComponentAttributeBag;
        }

        // autocomplete="off": Firefox would bring a printed disabled back on a reload, after the waits let it go.
        // The bag prints its own values as they are, so the names are escaped here.
        return new ComponentAttributeBag([
            'disabled'      => true,
            'autocomplete'  => 'off',
            'data-wait-for' => e(implode(self::SEPARATOR, array_unique($waits))),
        ]);
    }
}
