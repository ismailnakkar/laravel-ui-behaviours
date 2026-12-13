<?php

declare(strict_types=1);

namespace UiBehaviours;

use Illuminate\View\ComponentAttributeBag;

/**
 * A declared wait of @ismailnakkar/ui-behaviours' hold protocol: a button printed shut, naming the scripts it waits
 * for.
 */
final class DeclaredWait
{
    /**
     * @internal A button printed shut: autocomplete="off" keeps Firefox from restoring a saved state of it over the
     * printed one.
     */
    public const array SHUT = ['disabled' => true, 'autocomplete' => 'off'];

    /**
     * @internal The protocol's reasons showing waiting words, whose idle label waits in a
     * `<template data-idle-label>`.
     */
    public const string LABELLED = 'data-label-by';

    /** One space between names: the protocol reads `data-wait-for` as a space-separated list. */
    private const string SEPARATOR = ' ';

    /** The protocol's working reasons: the npm package's spinner.css draws the ring from it. */
    private const string BUSY = 'data-busy-by';

    /**
     * The ring shows from the first paint, so the button never shows its ready label while its busy waits work. The
     * labelled wait is busy too, so its words never show without the ring.
     *
     * @param  list<string>  $waits
     * @param  list<string>  $busy
     */
    public static function busy(array $waits = [], array $busy = [], ?string $labelledBy = null): ComponentAttributeBag
    {
        if ($labelledBy !== null) {
            $busy[] = $labelledBy;
        }

        $waits = [...$waits, ...$busy];

        if ($waits === []) {
            return new ComponentAttributeBag;
        }

        $attributes = [...self::SHUT, 'data-wait-for' => self::names($waits)];

        if ($busy !== []) {
            $attributes[self::BUSY] = self::names($busy);
        }

        if ($labelledBy !== null) {
            $attributes[self::LABELLED] = e($labelledBy);
        }

        return new ComponentAttributeBag($attributes);
    }

    /**
     * The bag prints its values raw, so they are escaped here.
     *
     * @param  array<string>  $names
     */
    private static function names(array $names): string
    {
        return e(implode(self::SEPARATOR, array_unique($names)));
    }
}
