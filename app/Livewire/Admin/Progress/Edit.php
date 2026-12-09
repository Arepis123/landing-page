<?php

namespace App\Livewire\Admin\Progress;

use App\Enums\ModuleStatus;
use App\Enums\PhaseStatus;
use App\Enums\ProgressStage;
use App\Livewire\Admin\Concerns\TracksSaves;
use App\Models\ProgressPage;
use App\Support\Icons;
use Flux\Flux;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts::admin')]
class Edit extends Component
{
    use TracksSaves;

    public ProgressPage $page;

    public string $name = '';

    public string $slug = '';

    public string $intro = '';

    public bool $isPublished = false;

    /** Which progress clients see first: 'design' or 'build'. */
    public string $stage = 'design';

    /** @var list<array{uid: string, name: string, icon: string, status: string, design_percent: int|string, percent: int|string}> */
    public array $modules = [];

    /** @var list<array{uid: string, title: string, when_label: string, status: string, icon: string, summary: string}> */
    public array $phases = [];

    public function mount(ProgressPage $page): void
    {
        $this->page = $page;
        $this->fillFromPage();
    }

    private function fillFromPage(): void
    {
        $page = $this->page->fresh(['modules', 'phases']);

        $this->name = $page->name;
        $this->slug = $page->slug;
        $this->intro = (string) $page->intro;
        $this->isPublished = $page->is_published;
        $this->stage = $page->stage->value;

        $this->modules = $page->modules->map(fn ($m) => [
            'uid' => Str::random(8), 'name' => $m->name, 'icon' => $m->icon,
            'status' => $m->status?->value ?? '', 'design_percent' => $m->design_percent, 'percent' => $m->percent,
        ])->all();

        $this->phases = $page->phases->map(fn ($p) => [
            'uid' => Str::random(8), 'title' => $p->title, 'when_label' => (string) $p->when_label,
            'status' => $p->status->value, 'icon' => $p->icon, 'summary' => (string) $p->summary,
        ])->all();
    }

    public function addModule(): void
    {
        $this->modules[] = ['uid' => Str::random(8), 'name' => '', 'icon' => 'squares-2x2', 'status' => '', 'design_percent' => 0, 'percent' => 0];
    }

    public function addPhase(): void
    {
        $this->phases[] = [
            'uid' => Str::random(8), 'title' => '', 'when_label' => 'Target date to be confirmed',
            'status' => PhaseStatus::Incomplete->value, 'icon' => 'flag', 'summary' => '',
        ];
    }

    public function remove(string $list, int $index): void
    {
        abort_unless(in_array($list, ['modules', 'phases'], true), 404);

        unset($this->{$list}[$index]);
        $this->{$list} = array_values($this->{$list});
    }

    public function move(string $list, int $index, int $by): void
    {
        abort_unless(in_array($list, ['modules', 'phases'], true), 404);

        $items = $this->{$list};
        $to = $index + $by;

        if (isset($items[$index], $items[$to])) {
            [$items[$index], $items[$to]] = [$items[$to], $items[$index]];
            $this->{$list} = $items;
        }
    }

    public function save(): void
    {
        $this->slug = str($this->slug)->slug()->toString();

        try {
            $this->validate($this->rules(), [], $this->attributeNames());
        } catch (ValidationException $e) {
            Flux::toast(text: 'Some fields need attention.', variant: 'danger');

            throw $e;
        }

        DB::transaction(function () {
            $this->page->update([
                'name' => $this->name,
                'slug' => $this->slug,
                'intro' => $this->intro ?: null,
                'is_published' => $this->isPublished,
                'stage' => $this->stage,
            ]);

            // Rows are rewritten in their new order; nothing else points at them.
            $this->page->modules()->delete();
            foreach ($this->modules as $i => $m) {
                $this->page->modules()->create([
                    'position' => $i, 'name' => $m['name'], 'icon' => $m['icon'],
                    'status' => $m['status'] ?: null, 'design_percent' => (int) $m['design_percent'], 'percent' => (int) $m['percent'],
                ]);
            }

            $this->page->phases()->delete();
            foreach ($this->phases as $i => $p) {
                $this->page->phases()->create([
                    'position' => $i, 'title' => $p['title'], 'when_label' => $p['when_label'] ?: null,
                    'status' => $p['status'], 'icon' => $p['icon'], 'summary' => $p['summary'] ?: null,
                ]);
            }

            $this->page->touch(); // the page's "Updated" date
        });

        $this->markSaved();
        Flux::toast(heading: 'Saved', text: $this->isPublished ? 'The page is updated for the client.' : 'Saved as a draft.', variant: 'success');
    }

    public function delete(): void
    {
        $this->page->delete();

        Flux::toast(text: "{$this->page->name} deleted.", variant: 'success');
        $this->redirectRoute('admin.progress.index', navigate: true);
    }

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'slug' => ['required', 'string', 'max:60', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('progress_pages', 'slug')->ignore($this->page->id)],
            'intro' => 'nullable|string|max:500',
            'isPublished' => 'boolean',
            'stage' => ['required', Rule::enum(ProgressStage::class)],
            'modules' => 'array|max:50',
            'modules.*.name' => 'required|string|max:100',
            'modules.*.icon' => ['required', Rule::in(Icons::OPTIONS)],
            'modules.*.status' => ['nullable', Rule::enum(ModuleStatus::class)],
            'modules.*.design_percent' => 'required|integer|min:0|max:100',
            'modules.*.percent' => 'required|integer|min:0|max:100',
            'phases' => 'array|max:30',
            'phases.*.title' => 'required|string|max:150',
            'phases.*.when_label' => 'nullable|string|max:100',
            'phases.*.status' => ['required', Rule::enum(PhaseStatus::class)],
            'phases.*.icon' => ['required', Rule::in(Icons::OPTIONS)],
            'phases.*.summary' => 'nullable|string|max:1000',
        ];
    }

    protected function attributeNames(): array
    {
        $names = ['slug' => 'link', 'intro' => 'introduction'];

        foreach (array_keys($this->modules) as $i) {
            $n = $i + 1;
            $names += [
                "modules.$i.name" => "module $n name", "modules.$i.icon" => "module $n icon",
                "modules.$i.design_percent" => "module $n screen design", "modules.$i.percent" => "module $n development",
            ];
        }

        foreach (array_keys($this->phases) as $i) {
            $n = $i + 1;
            $names += ["phases.$i.title" => "step $n title", "phases.$i.when_label" => "step $n date", "phases.$i.summary" => "step $n summary"];
        }

        return $names;
    }

    public function render()
    {
        $average = fn (ProgressStage $stage) => $this->modules
            ? (int) round(array_sum(array_map(fn ($m) => (int) $m[$stage->column()], $this->modules)) / count($this->modules))
            : 0;

        return view('livewire.admin.progress.edit', [
            'stages' => ProgressStage::cases(),
            'average' => $average,
            'icons' => Icons::OPTIONS,
            'moduleStatuses' => ModuleStatus::cases(),
            'phaseStatuses' => PhaseStatus::cases(),
        ])->title($this->page->name.' · Progress pages');
    }
}
