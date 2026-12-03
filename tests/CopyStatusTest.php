<?php

declare(strict_types=1);

namespace UiBehaviours\Tests;

use Illuminate\Support\Facades\Blade;
use Illuminate\View\ViewException;

final class CopyStatusTest extends ComponentTestCase
{
    public function test_with_no_attributes_it_prints_the_words_alone(): void
    {
        $this->assertSame(
            '<p role="status" data-copied-text="Copied" data-copy-failed-text="Copy it by hand"></p>',
            Blade::render('<x-ui-behaviours::copy-status copied="Copied" failed="Copy it by hand" />'),
        );
    }

    public function test_the_words_are_escaped(): void
    {
        $this->assertSame(
            '<p role="status" data-copied-text="&quot;&gt;x" data-copy-failed-text="a &amp; b"></p>',
            Blade::render('<x-ui-behaviours::copy-status :copied="$copied" :failed="$failed" />', [
                'copied' => '">x',
                'failed' => 'a & b',
            ]),
        );
    }

    public function test_the_words_for_a_refusal_are_required(): void
    {
        $this->expectException(ViewException::class);

        Blade::render('<x-ui-behaviours::copy-status copied="Copied" />');
    }

    public function test_the_words_for_a_copy_are_required(): void
    {
        $this->expectException(ViewException::class);

        Blade::render('<x-ui-behaviours::copy-status failed="Copy it by hand" />');
    }
}
