<?php

namespace App\Enums;

/** A roadmap step's state. The values match Flux's timeline item statuses. */
enum PhaseStatus: string
{
    case Complete = 'complete';
    case Current = 'current';
    case Incomplete = 'incomplete';

    public function label(): string
    {
        return match ($this) {
            self::Complete => 'Done',
            self::Current => 'Current',
            self::Incomplete => 'Upcoming',
        };
    }
}
