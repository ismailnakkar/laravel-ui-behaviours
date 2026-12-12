<?php

declare(strict_types=1);

namespace UiBehaviours\Tests;

use Illuminate\Support\Facades\Blade;
use UiBehaviours\DeclaredWait;
use UiBehaviours\ShowIf;

/**
 * Every piece's markup, pinned literally. Each string carries what @ismailnakkar/ui-behaviours' README examples carry
 * (same attributes and values; the app's own attributes come last, and boolean ones print as name="name"). The markup
 * is frozen: a failure here is a break of the protocol, so the change is a major, not a fix to this test.
 */
final class ProtocolConformanceTest extends ComponentTestCase
{
    /** "Waiting for a script" and "The hold protocol": `data-wait-for`, printed with `disabled`. */
    public function test_a_declared_wait(): void
    {
        $this->assertSame(
            'disabled="disabled" autocomplete="off" data-wait-for="ladder captcha"',
            (string)DeclaredWait::busy(waits: ['ladder', 'captcha']),
        );
    }

    /**
     * "Waiting for a script", "Busy spinner" and "The hold protocol": a declared wait printed busy with words, the
     * waits' `data-wait-for` with `disabled`, and the busy one in `data-busy-by` and `data-label-by`.
     */
    public function test_a_declared_wait_busy_with_words_from_the_first_paint(): void
    {
        $this->assertSame(
            'disabled="disabled" autocomplete="off" data-wait-for="ladder captcha" data-busy-by="captcha"'
            . ' data-label-by="captcha"',
            (string)DeclaredWait::busy(waits: ['ladder'], labelledBy: 'captcha'),
        );
    }

    /**
     * "The hold protocol": the idle label waits in a `<template data-idle-label>`, the button's first child, and the
     * words are a text node after it; the README's example, printed as it shows it.
     */
    public function test_the_waiting_words_with_the_idle_label_kept(): void
    {
        $this->assertSame(
            "<button type=\"submit\"\n        "
            . 'disabled="disabled" autocomplete="off" data-wait-for="ladder captcha" data-busy-by="captcha"'
            . ' data-label-by="captcha"><template data-idle-label>Sign in</template>Loading…</button>',
            Blade::render(<<<'BLADE'
                @use('UiBehaviours\DeclaredWait')
                <button type="submit"
                        {{ DeclaredWait::busy(waits: ['ladder'], labelledBy: 'captcha') }}><x-ui-behaviours::waiting-label
                        :label="__('Loading…')">{{ __('Sign in') }}</x-ui-behaviours::waiting-label></button>
                BLADE),
        );
    }

    /**
     * "Counting down a wait" and "The hold protocol": a cooldown printed shut with its words, plain (no ring), the
     * seconds left and the app's words with `:time` for the countdown behaviour, and the idle label kept.
     */
    public function test_a_countdown_with_its_words_from_the_first_paint(): void
    {
        $this->assertSame(
            "<button type=\"submit\"\n        "
            . 'disabled="disabled" autocomplete="off" data-wait-for="cooldown" data-label-by="cooldown"'
            . ' data-countdown-seconds="42" data-countdown-words="Send again in :time"><template data-idle-label>'
            . 'Send a new code</template>Send again in 42 seconds</button>',
            Blade::render(<<<'BLADE'
                @use('UiBehaviours\DeclaredWait')
                <button type="submit"
                        {{ DeclaredWait::countdown(42, 'Send again in :time') }}><x-ui-behaviours::waiting-label
                        :label="DeclaredWait::countdownLabel(42, 'Send again in :time')">Send a new code</x-ui-behaviours::waiting-label></button>
                BLADE),
        );
    }

    /**
     * "Counting down a wait" and "The hold protocol": the cooldown button counting, the countdown's attributes after
     * `type="submit"`, then the app's own (a class first, as Blade's `merge()` prints it), and the idle label kept.
     */
    public function test_a_cooldown_button_counting_down(): void
    {
        $this->assertSame(
            '<button type="submit" disabled="disabled" autocomplete="off" data-wait-for="cooldown"'
            . ' data-label-by="cooldown" data-countdown-seconds="42" data-countdown-words="Send again in :time"'
            . ' class="link-button" form="resend"><template data-idle-label>Send a new code</template>Send again in 42 seconds'
            . '</button>',
            Blade::render(<<<'BLADE'
                <x-ui-behaviours::cooldown-button form="resend" class="link-button" :seconds="42"
                    words="Send again in :time">Send a new code</x-ui-behaviours::cooldown-button>
                BLADE),
        );
    }

    /** "Counting down a wait": with no seconds left the button is open, with its own label. */
    public function test_a_cooldown_button_open(): void
    {
        $this->assertSame(
            '<button type="submit" class="link-button" form="resend">Send a new code</button>',
            Blade::render(<<<'BLADE'
                <x-ui-behaviours::cooldown-button form="resend" class="link-button" :seconds="0"
                    words="Send again in :time">Send a new code</x-ui-behaviours::cooldown-button>
                BLADE),
        );
    }

    /** "Counting down a wait": under a longer cap the button is shut, with its own label and nothing counting. */
    public function test_a_cooldown_button_shut(): void
    {
        $this->assertSame(
            '<button type="submit" disabled="disabled" autocomplete="off" class="link-button" form="resend">Send a new code</button>',
            Blade::render(<<<'BLADE'
                <x-ui-behaviours::cooldown-button form="resend" class="link-button" :seconds="42"
                    words="Send again in :time" shut>Send a new code</x-ui-behaviours::cooldown-button>
                BLADE),
        );
    }

    /** "The hold protocol": `data-hold-status` marks the page's `role="status"` region. */
    public function test_the_hold_status_region(): void
    {
        $this->assertSame('<p role="status" data-hold-status></p>', Blade::render('<x-ui-behaviours::hold-status />'));
    }

    /** "`data-copy-status="id"`": the region holds `data-copied-text` and `data-copy-failed-text`. */
    public function test_the_copy_status_region(): void
    {
        $this->assertSame(
            '<p role="status" data-copied-text="Link copied"'
            . ' data-copy-failed-text="Copy blocked: copy the selected link by hand"'
            . ' id="short-url-status" class="sr-only"></p>',
            Blade::render(<<<'BLADE'
                <x-ui-behaviours::copy-status id="short-url-status" class="sr-only"
                    copied="Link copied" failed="Copy blocked: copy the selected link by hand" />
                BLADE),
        );
    }

    /**
     * "`data-show-modal="id"`", "`closedby="any"`" and Accessibility: a native dialog with the id an opener names,
     * labelled by its title, closed by a backdrop click.
     */
    public function test_a_dialog(): void
    {
        $this->assertSame(
            '<dialog id="modal-shorten" aria-labelledby="modal-title-shorten" closedby="any">'
            . '<h2 id="modal-title-shorten">Shorten a link</h2></dialog>',
            Blade::render(<<<'BLADE'
                <x-ui-behaviours::dialog id="shorten"><x-ui-behaviours::dialog-title>Shorten a link</x-ui-behaviours::dialog-title></x-ui-behaviours::dialog>
                BLADE),
        );
    }

    /** "`data-open-on-load`": a dialog opened when the behaviours install. */
    public function test_a_dialog_opened_on_load(): void
    {
        $this->assertSame(
            '<dialog id="modal-recovery-codes" aria-labelledby="modal-title-recovery-codes" closedby="any"'
            . ' data-open-on-load="data-open-on-load"></dialog>',
            Blade::render('<x-ui-behaviours::dialog id="recovery-codes" open-on-load></x-ui-behaviours::dialog>'),
        );
    }

    /** "`data-close-modal`": a button in a dialog that closes it. */
    public function test_a_dialogs_close_button(): void
    {
        $this->assertSame(
            '<button type="button" data-close-modal>Cancel</button>',
            Blade::render('<x-ui-behaviours::dialog-close>Cancel</x-ui-behaviours::dialog-close>'),
        );
    }

    /** "`data-show-if="name=value"`": the chosen value's elements printed shown. */
    public function test_a_shown_choice(): void
    {
        $this->assertSame('data-show-if="method=paypal"', (string)ShowIf::attributes('method', 'paypal', true));
    }

    /** "`data-show-if="name=value"`": the other values' elements printed `hidden`. */
    public function test_a_hidden_choice(): void
    {
        $this->assertSame(
            'data-show-if="method=usdt_polygon" hidden="hidden"',
            (string)ShowIf::attributes('method', 'usdt_polygon', false),
        );
    }
}
