<?php

namespace App\Support;

class Words
{
    private const NUMBERS = ['zero', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten',
        'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen', 'twenty'];

    /** "nine" for 9, digits from 21 up. */
    public static function number(int $n): string
    {
        return self::NUMBERS[$n] ?? (string) $n;
    }
}
