<?php

declare(strict_types=1);

namespace UiBehaviours\Tests\Fixtures;

/** An int-backed choice: its value is printed as a string. */
enum Tier: int
{
    case basic = 1;
}
