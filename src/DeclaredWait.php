<?php

declare(strict_types=1);

namespace UiBehaviours;

use Carbon\CarbonInterface;
use Carbon\CarbonInterval;
use Illuminate\Support\Facades\App;
use Illuminate\View\ComponentAttributeBag;

/**
 * A declared wait of @ismailnakkar/ui-behaviours' hold protocol: a button printed shut, naming the scripts it waits
 * for.
 */
final class DeclaredWait
{
    /** One space between names: the protocol reads `data-wait-for` as a space-separated list. */
    private const string SEPARATOR = ' ';

    /** The protocol's working reasons: the npm package's spinner.css draws the ring from it. */
    private const string BUSY = 'data-busy-by';

    /** The protocol's reasons showing waiting words, whose idle label waits in a `<template data-idle-label>`. */
    private const string LABELLED = 'data-label-by';

    /** The wait the npm package's countdown behaviour claims, and lets go when its seconds run out. */
    private const string COOLDOWN = 'cooldown';

    private const string COUNTDOWN_SECONDS = 'data-countdown-seconds';

    private const string COUNTDOWN_WORDS = 'data-countdown-words';

    /** Where the time left goes, written out in words, in the browser as on the first paint. */
    private const string TIME = ':time';

    private const int SECONDS_PER_HOUR = CarbonInterface::SECONDS_PER_MINUTE * CarbonInterface::MINUTES_PER_HOUR;

    /**
     * The ring shows from the first paint, so the button never shows its ready label while its busy waits work. The
     * labelled wait is busy too, so its words never show without the ring.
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
     * A cooldown is a wait on the visitor, so it is labelled but never busy: no ring. `$words` holds `:time`, filled
     * by the countdown behaviour each second and by `countdownLabel()` for the first paint.
     */
    public static function countdown(int $seconds, string $words): ComponentAttributeBag
    {
        if ($seconds <= 0) {
            return new ComponentAttributeBag;
        }

        return new ComponentAttributeBag([
            ...self::attributes(self::COOLDOWN)->getAttributes(),
            self::LABELLED          => self::COOLDOWN,
            self::COUNTDOWN_SECONDS => (string)$seconds,
            self::COUNTDOWN_WORDS   => e($words),
        ]);
    }

    /**
     * The words `countdown()`'s button shows on the first paint, the time left in them as the countdown behaviour
     * puts it; null, so the label prints alone, when no seconds are left.
     */
    public static function countdownLabel(int $seconds, string $words): ?string
    {
        return $seconds > 0 ? str_replace(self::TIME, self::timeLeft($seconds), $words) : null;
    }

    /**
     * Hours, minutes and seconds in the app's locale, a unit at zero left out, as the browser's Intl.DurationFormat
     * writes them; its words for that first second may differ slightly. Laravel does not pass its locale to Carbon.
     */
    private static function timeLeft(int $seconds): string
    {
        return CarbonInterval::hours(intdiv($seconds, self::SECONDS_PER_HOUR))
            ->minutes(intdiv($seconds % self::SECONDS_PER_HOUR, CarbonInterface::SECONDS_PER_MINUTE))
            ->seconds($seconds % CarbonInterface::SECONDS_PER_MINUTE)
            ->locale(App::currentLocale())
            ->forHumans(['join' => true]);
    }

    private static function attributes(string ...$waits): ComponentAttributeBag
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
     * The bag prints its values raw, so they are escaped here.
     *
     * @param  array<string>  $names
     */
    private static function names(array $names): string
    {
        return e(implode(self::SEPARATOR, array_unique($names)));
    }
}
