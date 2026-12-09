<?php

namespace App\Models;

use App\Enums\ModuleStatus;
use App\Enums\ProgressStage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgressModule extends Model
{
    protected $fillable = ['position', 'name', 'icon', 'status', 'percent', 'design_percent'];

    protected function casts(): array
    {
        return ['status' => ModuleStatus::class, 'percent' => 'integer', 'design_percent' => 'integer'];
    }

    /** Progress in one stage: screen design or development. */
    public function percentFor(ProgressStage $stage): int
    {
        return (int) $this->{$stage->column()};
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(ProgressPage::class, 'progress_page_id');
    }
}
