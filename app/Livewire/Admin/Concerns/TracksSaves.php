<?php

namespace App\Livewire\Admin\Concerns;

use Livewire\Attributes\Locked;

/**
 * Tells the browser when the form was saved. The page compares the fields with
 * how they were at the last save, to show "Unsaved changes" and to ask before
 * leaving (see unsavedChanges in resources/js/app.js).
 */
trait TracksSaves
{
    /** Goes up by one on every successful save. */
    #[Locked]
    public int $savedVersion = 0;

    /** The fields the last save covered. Empty means the whole form. */
    #[Locked]
    public array $savedFields = [];

    protected function markSaved(string ...$fields): void
    {
        $this->savedFields = $fields;
        $this->savedVersion++;
    }
}
