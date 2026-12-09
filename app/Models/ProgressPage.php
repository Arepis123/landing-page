<?php

namespace App\Models;

use App\Enums\ProgressStage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A client's development progress page, shown at /progress/{slug}. */
class ProgressPage extends Model
{
    protected $fillable = ['slug', 'name', 'intro', 'is_published', 'stage'];

    /** New pages open on screen design: projects start with the prototype. */
    protected $attributes = ['stage' => 'design'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'stage' => ProgressStage::class];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function modules(): HasMany
    {
        return $this->hasMany(ProgressModule::class)->orderBy('position');
    }

    public function phases(): HasMany
    {
        return $this->hasMany(ProgressPhase::class)->orderBy('position');
    }

    /** Average of the modules' progress in a stage; by default the one clients see first. */
    public function overall(?ProgressStage $stage = null): int
    {
        return (int) round($this->modules->avg(($stage ?? $this->stage)->column()) ?? 0);
    }

    public function url(): string
    {
        return route('progress.show', $this);
    }

    /** Roadmap a new page starts with. Every step can be changed afterwards. */
    public static function defaultPhases(): array
    {
        return [
            ['title' => 'Requirements and kick-off', 'icon' => 'flag'],
            ['title' => 'Prototype and screen design', 'icon' => 'squares-2x2'],
            ['title' => 'Build the modules', 'icon' => 'code-bracket'],
            ['title' => 'Data migration', 'icon' => 'circle-stack'],
            ['title' => 'User acceptance testing', 'icon' => 'clipboard-document-check'],
            ['title' => 'Go-live and training', 'icon' => 'rocket-launch'],
        ];
    }
}
