<?php

namespace App\Enums;

/** The two kinds of module progress on a progress page. Clients switch between them. */
enum ProgressStage: string
{
    case Design = 'design';
    case Build = 'build';

    public function label(): string
    {
        return match ($this) {
            self::Design => 'Screen design',
            self::Build => 'Development',
        };
    }

    /** The progress_modules column (and editor field) holding this stage's percentage. */
    public function column(): string
    {
        return match ($this) {
            self::Design => 'design_percent',
            self::Build => 'percent',
        };
    }
}
