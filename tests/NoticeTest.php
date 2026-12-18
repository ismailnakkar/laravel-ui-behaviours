<?php

declare(strict_types=1);

namespace UiBehaviours\Tests;

use Illuminate\Support\Facades\Blade;
use Illuminate\View\ViewException;
use UiBehaviours\Tone;

final class NoticeTest extends ComponentTestCase
{
    /** "Yours come last": a class or a role of the app's follows the protocol's. */
    public function test_the_callers_attributes_follow(): void
    {
        $this->assertSame(
            '<div data-notice data-tone="danger" class="compact" role="alert"><div data-notice-body><div data-notice-copy>'
            . 'Withdrawals are on hold.</div></div></div>',
            Blade::render(
                '<x-ui-behaviours::notice :tone="$tone" class="compact" role="alert">Withdrawals are on hold.</x-ui-behaviours::notice>',
                ['tone' => Tone::danger],
            ),
        );
    }

    /** The copy is the app's markup, its title too, printed as written; its words are escaped where the app writes them. */
    public function test_the_copy_keeps_the_apps_markup(): void
    {
        $this->assertSame(
            '<div data-notice data-tone="warning"><div data-notice-body><div data-notice-copy><h3 data-notice-title>Mail cannot reach you</h3>'
            . '<p>&lt;b&gt;bounced&lt;/b&gt;</p></div></div></div>',
            Blade::render(
                '<x-ui-behaviours::notice :tone="$tone"><h3 data-notice-title>Mail cannot reach you</h3><p>{{ $why }}</p></x-ui-behaviours::notice>',
                ['tone' => Tone::warning, 'why' => '<b>bounced</b>'],
            ),
        );
    }

    public function test_an_action_without_an_icon(): void
    {
        $this->assertSame(
            '<div data-notice data-tone="success"><div data-notice-body><div data-notice-copy>Your email is verified.</div>'
            . '<div data-notice-action><button type="button">Continue</button></div></div></div>',
            Blade::render(
                '<x-ui-behaviours::notice :tone="$tone">Your email is verified.<x-slot:action><button type="button">Continue</button></x-slot:action></x-ui-behaviours::notice>',
                ['tone' => Tone::success],
            ),
        );
    }

    public function test_the_tone_is_a_case(): void
    {
        $this->expectException(ViewException::class);

        Blade::render('<x-ui-behaviours::notice tone="warning">Check this.</x-ui-behaviours::notice>');
    }
}
