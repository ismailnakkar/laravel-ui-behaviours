<?php

declare(strict_types=1);

namespace UiBehaviours;

/**
 * A toast's or a notice's tone, printed as its `data-tone`: @ismailnakkar/ui-behaviours draws its accent from it, and
 * hides a success or an info toast by itself.
 */
enum Tone: string
{
    /** The live role that interrupts: a refusal's. */
    private const string ALERT = 'alert';

    /** The polite live role, said once the reader is done. */
    private const string STATUS = 'status';

    case info = 'info';
    case success = 'success';
    case warning = 'warning';
    case danger = 'danger';

    /** Its toast's message's live role: only a danger interrupts. */
    public function role(): string
    {
        return match ($this) {
            self::info, self::success, self::warning => self::STATUS,
            self::danger                             => self::ALERT,
        };
    }
}
