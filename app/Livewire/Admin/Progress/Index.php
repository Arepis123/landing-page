<?php

namespace App\Livewire\Admin\Progress;

use App\Enums\PhaseStatus;
use App\Models\ProgressPage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::admin')]
#[Title('Progress pages')]
class Index extends Component
{
    public string $name = '';

    public string $slug = '';

    /** Fills the link from the name until the link is edited by hand. */
    public bool $slugTouched = false;

    public function updatedName(string $value): void
    {
        if (! $this->slugTouched) {
            $this->slug = str($value)->slug()->toString();
        }
    }

    public function updatedSlug(): void
    {
        $this->slugTouched = true;
    }

    public function create(): void
    {
        $this->slug = str($this->slug)->slug()->toString();

        $data = $this->validate([
            'name' => 'required|string|max:100',
            'slug' => ['required', 'string', 'max:60', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('progress_pages', 'slug')],
        ], [], ['slug' => 'link']);

        $page = DB::transaction(function () use ($data) {
            $page = ProgressPage::create($data + [
                'intro' => "Where {$data['name']} stands and what comes next. Updated as work moves forward.",
                'is_published' => false,
            ]);

            foreach (ProgressPage::defaultPhases() as $i => $phase) {
                $page->phases()->create($phase + [
                    'position' => $i,
                    'when_label' => 'Target date to be confirmed',
                    'status' => PhaseStatus::Incomplete,
                ]);
            }

            return $page;
        });

        $this->redirectRoute('admin.progress.edit', $page->id, navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.progress.index', [
            'pages' => ProgressPage::with('modules')->withCount('modules')->orderBy('name')->get(),
        ]);
    }
}
