<?php

declare(strict_types=1);

namespace UiBehaviours\Tests;

use Illuminate\Support\Facades\Blade;

final class CooldownButtonTest extends ComponentTestCase
{
    /** "Yours come last": the caller's attributes follow the protocol's. */
    public function test_the_callers_attributes_come_after_the_protocols(): void
    {
        $this->assertSame(
            '<button type="submit" disabled="disabled" autocomplete="off" data-wait-for="cooldown"'
            . ' data-label-by="cooldown" data-countdown-seconds="9" data-countdown-words="Wait :seconds s"'
            . ' form="resend" id="resend-button"><template data-idle-label>Resend</template>Wait 9 s</button>',
            Blade::render(<<<'BLADE'
                <x-ui-behaviours::cooldown-button form="resend" id="resend-button" :seconds="9"
                    words="Wait :seconds s">Resend</x-ui-behaviours::cooldown-button>
                BLADE),
        );
    }

    public function test_the_label_keeps_its_markup(): void
    {
        $this->assertSame(
            '<button type="submit"><svg aria-hidden="true"></svg> <b>Resend</b></button>',
            Blade::render(<<<'BLADE'
                <x-ui-behaviours::cooldown-button :seconds="0" words="Wait :seconds s"><svg aria-hidden="true"></svg> <b>Resend</b></x-ui-behaviours::cooldown-button>
                BLADE),
        );
    }

    public function test_the_words_are_escaped_once(): void
    {
        $this->assertSame(
            '<button type="submit" disabled="disabled" autocomplete="off" data-wait-for="cooldown"'
            . ' data-label-by="cooldown" data-countdown-seconds="5" data-countdown-words="&quot;&gt;&lt;b&gt; a &amp; :seconds">'
            . '<template data-idle-label>Resend</template>&quot;&gt;&lt;b&gt; a &amp; 5</button>',
            Blade::render(
                '<x-ui-behaviours::cooldown-button :seconds="5" :words="$words">Resend</x-ui-behaviours::cooldown-button>',
                ['words' => '"><b> a & :seconds'],
            ),
        );
    }

    /** A cap outlasts any short wait: nothing counts down under it. */
    public function test_shut_ignores_the_seconds_left(): void
    {
        $this->assertSame(
            '<button type="submit" disabled="disabled" autocomplete="off" class="link">Resend</button>',
            Blade::render(<<<'BLADE'
                <x-ui-behaviours::cooldown-button class="link" :seconds="42" words="Wait :seconds s"
                    shut>Resend</x-ui-behaviours::cooldown-button>
                BLADE),
        );
    }

    public function test_the_callers_type_replaces_submit(): void
    {
        $this->assertSame(
            '<button type="button">Resend</button>',
            Blade::render(<<<'BLADE'
                <x-ui-behaviours::cooldown-button type="button" :seconds="0"
                    words="Wait :seconds s">Resend</x-ui-behaviours::cooldown-button>
                BLADE),
        );
    }
}
