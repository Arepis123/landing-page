<?php

namespace App\Enums;

/** Badge shown next to a module on a progress page. A module with no status shows no badge. */
enum ModuleStatus: string
{
    case InProgress = 'in_progress';
    case Review = 'review';
    case Done = 'done';

    public function label(): string
    {
        return match ($this) {
            self::InProgress => 'In progress',
            self::Review => 'Ready for review',
            self::Done => 'Completed',
        };
    }

    /** Flux badge colour. */
    public function color(): string
    {
        return match ($this) {
            self::InProgress => 'amber',
            self::Review => 'blue',
            self::Done => 'green',
        };
    }
}
