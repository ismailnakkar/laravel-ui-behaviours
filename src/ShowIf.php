<?php

declare(strict_types=1);

namespace UiBehaviours;

use BackedEnum;
use Illuminate\View\ComponentAttributeBag;

/**
 * An element of @ismailnakkar/ui-behaviours' `data-show-if`: shown while the radio, checkbox or select `field` holds
 * `value`, printed shown or `hidden` by the server for the value chosen now.
 */
final class ShowIf
{
    /** Between the field's name and its value: the script splits `data-show-if` at its first one. */
    private const string SEPARATOR = '=';

    /** `data-show-if="field=value"`, and `hidden` when the element is not shown now. A case stands for its value. */
    public static function attributes(string $field, BackedEnum|string $value, bool $shown): ComponentAttributeBag
    {
        $value = $value instanceof BackedEnum ? (string)$value->value : $value;

        // The bag prints its own values as they are, so the condition is escaped here.
        return new ComponentAttributeBag([
            'data-show-if' => e($field . self::SEPARATOR . $value),
            'hidden'       => ! $shown,
        ]);
    }
}
