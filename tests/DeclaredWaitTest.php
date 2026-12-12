<?php

declare(strict_types=1);

namespace UiBehaviours\Tests;

use Illuminate\Support\Facades\App;
use UiBehaviours\DeclaredWait;

// countdownLabel() reads the app's locale.
final class DeclaredWaitTest extends ComponentTestCase
{
    public function test_a_wait_named_twice_is_listed_once(): void
    {
        $this->assertSame(
            'disabled="disabled" autocomplete="off" data-wait-for="ladder captcha"',
            (string)DeclaredWait::busy(waits: ['ladder', 'captcha', 'ladder']),
        );
    }

    public function test_nothing_to_wait_for_prints_nothing(): void
    {
        $this->assertSame('', (string)DeclaredWait::busy());
    }

    public function test_a_wait_name_is_escaped(): void
    {
        $this->assertSame(
            'disabled="disabled" autocomplete="off" data-wait-for="&quot;&gt;x"',
            (string)DeclaredWait::busy(waits: ['">x']),
        );
    }

    public function test_the_attributes_merge_into_a_buttons_own(): void
    {
        $this->assertSame(
            'class="btn" disabled="disabled" autocomplete="off" data-wait-for="cooldown"',
            (string)DeclaredWait::busy(waits: ['cooldown'])->merge(['class' => 'btn']),
        );
    }

    /** A check before the press without words of its own (the ads): the ring beside the button's own content. */
    public function test_a_busy_wait_rings_without_words(): void
    {
        $this->assertSame(
            'disabled="disabled" autocomplete="off" data-wait-for="ladder centratag" data-busy-by="centratag"',
            (string)DeclaredWait::busy(waits: ['ladder'], busy: ['centratag']),
        );
    }

    /** Never the words without the ring: the labelled wait is busy too, and every busy one a declared wait. */
    public function test_a_labelled_wait_is_busy_and_declared_after_the_others(): void
    {
        $this->assertSame(
            'disabled="disabled" autocomplete="off" data-wait-for="ladder centratag captcha"'
            . ' data-busy-by="centratag captcha" data-label-by="captcha"',
            (string)DeclaredWait::busy(waits: ['ladder'], busy: ['centratag'], labelledBy: 'captcha'),
        );
    }

    public function test_a_name_given_twice_is_listed_once(): void
    {
        $this->assertSame(
            'disabled="disabled" autocomplete="off" data-wait-for="captcha ladder" data-busy-by="ladder captcha"'
            . ' data-label-by="captcha"',
            (string)DeclaredWait::busy(
                waits: ['captcha', 'ladder'],
                busy: ['ladder', 'captcha'],
                labelledBy: 'captcha',
            ),
        );
    }

    public function test_a_labelled_wait_alone_waits_for_itself(): void
    {
        $this->assertSame(
            'disabled="disabled" autocomplete="off" data-wait-for="check" data-busy-by="check" data-label-by="check"',
            (string)DeclaredWait::busy(labelledBy: 'check'),
        );
    }

    public function test_busy_and_labelled_names_are_escaped(): void
    {
        $this->assertSame(
            'disabled="disabled" autocomplete="off" data-wait-for="&quot;&gt;x &lt;y" data-busy-by="&quot;&gt;x &lt;y"'
            . ' data-label-by="&lt;y"',
            (string)DeclaredWait::busy(busy: ['">x'], labelledBy: '<y'),
        );
    }

    /** A plain wait on the visitor: labelled, never busy, with the seconds and words for the countdown behaviour. */
    public function test_a_countdown_is_a_labelled_cooldown_with_its_seconds_and_words(): void
    {
        $this->assertSame(
            'disabled="disabled" autocomplete="off" data-wait-for="cooldown" data-label-by="cooldown"'
            . ' data-countdown-seconds="42" data-countdown-words="Send again in :time"',
            (string)DeclaredWait::countdown(42, 'Send again in :time'),
        );
    }

    public function test_no_seconds_left_prints_nothing(): void
    {
        $this->assertSame('', (string)DeclaredWait::countdown(0, 'Send again in :time'));
        $this->assertSame('', (string)DeclaredWait::countdown(-3, 'Send again in :time'));
    }

    public function test_the_countdown_words_are_escaped(): void
    {
        $this->assertSame(
            'disabled="disabled" autocomplete="off" data-wait-for="cooldown" data-label-by="cooldown"'
            . ' data-countdown-seconds="5" data-countdown-words="&quot;&gt;&lt;b&gt; :time"',
            (string)DeclaredWait::countdown(5, '"><b> :time'),
        );
    }

    public function test_the_first_paint_words_carry_the_time_left_written_out(): void
    {
        $this->assertSame('Send again in 1 second', DeclaredWait::countdownLabel(1, 'Send again in :time'));
        $this->assertSame('Send again in 42 seconds', DeclaredWait::countdownLabel(42, 'Send again in :time'));
        $this->assertSame('Try again in 1 hour, 2 minutes and 5 seconds', DeclaredWait::countdownLabel(3725, 'Try again in :time'));
    }

    public function test_a_unit_at_zero_is_left_out(): void
    {
        $this->assertSame('Try again in 1 hour and 5 seconds', DeclaredWait::countdownLabel(3605, 'Try again in :time'));
    }

    public function test_the_time_left_is_written_in_the_app_locale(): void
    {
        App::setLocale('fr');

        $this->assertSame('Réessayez dans 2 minutes et 5 secondes', DeclaredWait::countdownLabel(125, 'Réessayez dans :time'));
    }

    /** No words, so waiting-label prints the button's label alone. */
    public function test_no_seconds_left_has_no_first_paint_words(): void
    {
        $this->assertNull(DeclaredWait::countdownLabel(0, 'Send again in :time'));
    }
}
