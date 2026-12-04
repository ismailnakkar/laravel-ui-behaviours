<?php

declare(strict_types=1);

namespace UiBehaviours\Tests;

use Illuminate\Support\Facades\Blade;

final class WaitingLabelTest extends ComponentTestCase
{
    /** The label's own markup comes back as it was, so it is kept as given; the words are text. */
    public function test_it_keeps_the_label_as_printed_and_escapes_the_words(): void
    {
        $this->assertSame(
            '<template data-idle-label><svg aria-hidden="true"></svg> <b>Sign in</b></template>&lt;Wait&gt;…',
            Blade::render(<<<'BLADE'
                <x-ui-behaviours::waiting-label label="<Wait>…">
                    <svg aria-hidden="true"></svg> <b>Sign in</b>
                </x-ui-behaviours::waiting-label>
                BLADE),
        );
    }

    /** Empty words are none, as an empty data-waiting-label: the label shows, never a blank button. */
    public function test_no_words_print_the_label_alone(): void
    {
        $this->assertSame(
            'Sign in',
            Blade::render('<x-ui-behaviours::waiting-label label="">Sign in</x-ui-behaviours::waiting-label>'),
        );
        $this->assertSame(
            'Sign in',
            Blade::render('<x-ui-behaviours::waiting-label :label="null">Sign in</x-ui-behaviours::waiting-label>'),
        );
    }
}
