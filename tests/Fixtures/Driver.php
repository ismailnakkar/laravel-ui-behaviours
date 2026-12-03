<?php

declare(strict_types=1);

namespace UiBehaviours\Tests\Fixtures;

/** A choice an app keeps as an enum, such as a storage driver. */
enum Driver: string
{
    case local = 'local';
    // Its name differs from its value: the attribute carries the value.
    case objectStorage = 's3';
}
