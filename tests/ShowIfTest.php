<?php

declare(strict_types=1);

namespace UiBehaviours\Tests;

use PHPUnit\Framework\TestCase;
use UiBehaviours\ShowIf;
use UiBehaviours\Tests\Fixtures\Driver;
use UiBehaviours\Tests\Fixtures\Tier;

final class ShowIfTest extends TestCase
{
    public function test_a_case_is_named_by_its_value(): void
    {
        $this->assertSame(
            'data-show-if="driver=s3"',
            (string)ShowIf::attributes('driver', Driver::objectStorage, true),
        );
    }

    public function test_an_int_backed_case_is_named_by_its_value(): void
    {
        $this->assertSame('data-show-if="tier=1"', (string)ShowIf::attributes('tier', Tier::basic, true));
    }

    public function test_the_field_and_value_are_escaped(): void
    {
        $this->assertSame(
            'data-show-if="a&quot;=&lt;b&gt;" hidden="hidden"',
            (string)ShowIf::attributes('a"', '<b>', false),
        );
    }

    public function test_the_attributes_merge_into_an_elements_own(): void
    {
        $this->assertSame(
            'class="field-hint" data-show-if="method=paypal" hidden="hidden"',
            (string)ShowIf::attributes('method', 'paypal', false)->merge(['class' => 'field-hint']),
        );
    }
}
