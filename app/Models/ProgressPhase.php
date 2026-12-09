<?php

namespace App\Models;

use App\Enums\PhaseStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgressPhase extends Model
{
    protected $fillable = ['position', 'title', 'when_label', 'status', 'icon', 'summary'];

    protected function casts(): array
    {
        return ['status' => PhaseStatus::class];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(ProgressPage::class, 'progress_page_id');
    }
}
