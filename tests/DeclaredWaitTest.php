<?php

declare(strict_types=1);

namespace UiBehaviours\Tests;

use PHPUnit\Framework\TestCase;
use UiBehaviours\DeclaredWait;

final class DeclaredWaitTest extends TestCase
{
    public function test_a_wait_named_twice_is_listed_once(): void
    {
        $this->assertSame(
            'disabled="disabled" autocomplete="off" data-wait-for="ladder captcha"',
            (string)DeclaredWait::attributes('ladder', 'captcha', 'ladder'),
        );
    }

    public function test_nothing_to_wait_for_prints_nothing(): void
    {
        $this->assertSame('', (string)DeclaredWait::attributes());
    }

    public function test_a_wait_name_is_escaped(): void
    {
        $this->assertSame(
            'disabled="disabled" autocomplete="off" data-wait-for="&quot;&gt;x"',
            (string)DeclaredWait::attributes('">x'),
        );
    }

    public function test_the_attributes_merge_into_a_buttons_own(): void
    {
        $this->assertSame(
            'class="btn" disabled="disabled" autocomplete="off" data-wait-for="cooldown"',
            (string)DeclaredWait::attributes('cooldown')->merge(['class' => 'btn']),
        );
    }
}
