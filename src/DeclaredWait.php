<?php

declare(strict_types=1);

namespace UiBehaviours;

use Illuminate\View\ComponentAttributeBag;

/**
 * A declared wait of @ismailnakkar/ui-behaviours' hold protocol: a button printed shut and naming the scripts it waits
 * for before its first press, which claim their names and let go when done. Those that work by themselves may be
 * printed busy, with the ring from the first paint, and one of them labelled, with its waiting words too.
 */
final class DeclaredWait
{
    /** One space between names: the protocol reads `data-wait-for` as a space-separated list. */
    private const string SEPARATOR = ' ';

    /** The protocol's working reasons: the npm package's spinner.css draws the ring from it. */
    private const string BUSY = 'data-busy-by';

    /** The protocol's reasons showing waiting words, whose idle label waits in a `<template data-idle-label>`. */
    private const string LABELLED = 'data-label-by';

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
        return new ComponentAttributeBag([
            'disabled'      => true,
            'autocomplete'  => 'off',
            'data-wait-for' => self::names($waits),
        ]);
    }

    /**
     * `attributes()` of `$waits`, then `$busy` and `$labelledBy`, which also go in `data-busy-by`, and `$labelledBy`
     * in `data-label-by`: from the first paint the button looks as its waiters' `hold(button, name, {busy: true})`
     * leave it, the ring beside its own content, and with `$labelledBy` as `{busy: true, waitingLabel: true}` leaves
     * it, the ring beside the waiting words <x-ui-behaviours::waiting-label> prints as its content. For waits that work by
     * themselves before the press (a captcha loading, the ads), so the button never shows its ready label while they
     * work. The labelled wait is busy too, so the words never show without the ring.
     *
     * @param  list<string>  $waits
     * @param  list<string>  $busy
     */
    public static function busy(array $waits = [], array $busy = [], ?string $labelledBy = null): ComponentAttributeBag
    {
        $labelled = $labelledBy === null ? [] : [$labelledBy];
        $busy = [...$busy, ...$labelled];
        $attributes = self::attributes(...$waits, ...$busy)->getAttributes();

        if ($busy !== []) {
            $attributes[self::BUSY] = self::names($busy);
        }

        if ($labelled !== []) {
            $attributes[self::LABELLED] = self::names($labelled);
        }

        return new ComponentAttributeBag($attributes);
    }

    /**
     * One protocol list, each name once and in order. The bag prints its own values as they are, so they are escaped
     * here.
     *
     * @param  array<string>  $names
     */
    private static function names(array $names): string
    {
        return e(implode(self::SEPARATOR, array_unique($names)));
    }
}
