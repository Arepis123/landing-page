<?php

namespace App\Livewire\Admin\Landing;

use App\Livewire\Admin\Concerns\TracksSaves;
use App\Support\Icons;
use App\Support\LandingContent;
use Flux\Flux;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Edits one landing page section. The form is built from the section's
 * description in LandingContent::sections(), so every section shares this screen.
 */
#[Layout('layouts::admin')]
class Edit extends Component
{
    use TracksSaves;

    #[Locked]
    public string $section = '';

    /** Values of an 'object' section, by field name. */
    public array $fields = [];

    /** Items of a 'list' section. Each carries a _uid so the screen can track it while it moves. */
    public array $items = [];

    public function mount(string $section): void
    {
        $this->section = $section;
        $this->load(LandingContent::raw($section));
    }

    public function add(): void
    {
        $uid = Str::random(8);
        $this->items[] = ['_uid' => $uid] + $this->toForm([]);
        $this->dispatch('landing-open', uids: [$uid]);
    }

    public function remove(string $list, int $index): void
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    public function move(string $list, int $index, int $by): void
    {
        $to = $index + $by;

        if (isset($this->items[$index], $this->items[$to])) {
            [$this->items[$index], $this->items[$to]] = [$this->items[$to], $this->items[$index]];
        }
    }

    public function save(): void
    {
        try {
            $this->validate($this->rules(), [], $this->attributeNames());
        } catch (ValidationException $e) {
            // Open the collapsed items that have a problem, so the messages can be seen.
            $uids = collect(array_keys($e->errors()))
                ->map(fn ($key) => preg_match('/^items\.(\d+)\./', $key, $m) ? ($this->items[$m[1]]['_uid'] ?? null) : null)
                ->filter()->unique()->values()->all();
            $this->dispatch('landing-open', uids: $uids);
            Flux::toast(text: 'Some fields need attention.', variant: 'danger');

            throw $e;
        }

        if ($this->schema()['type'] === 'object') {
            $value = $this->fromForm($this->fields);
        } else {
            $value = array_map(fn ($item) => $this->fromForm($item) + (isset($item['key']) ? ['key' => $item['key']] : []), $this->items);
            $value = ($this->schema()['keyed'] ?? false) ? $this->withKeys($value) : $value;
        }

        LandingContent::save($this->section, $value);
        $this->load($value);
        $this->markSaved();

        Flux::toast(heading: 'Saved', text: 'The landing page is updated.', variant: 'success');
    }

    public function resetToDefault(): void
    {
        LandingContent::reset($this->section);
        $this->load(LandingContent::defaults()[$this->section]);
        $this->markSaved();
        Flux::modal('reset-section')->close();

        Flux::toast(text: 'Back to the original content.', variant: 'success');
    }

    private function schema(): array
    {
        return LandingContent::sections()[$this->section];
    }

    private function load(array $value): void
    {
        if ($this->schema()['type'] === 'object') {
            $this->fields = $this->toForm($value);
            $this->items = [];

            return;
        }

        $this->fields = [];
        $this->items = array_map(
            fn ($item) => ['_uid' => Str::random(8)] + $this->toForm($item) + (isset($item['key']) ? ['key' => $item['key']] : []),
            array_values($value),
        );
    }

    /** Stored values to form values: lists become one entry per line. */
    private function toForm(array $values): array
    {
        $form = [];

        foreach ($this->schema()['fields'] as $name => $field) {
            $v = $values[$name] ?? null;
            $form[$name] = match ($field['type']) {
                'lines' => implode("\n", (array) $v),
                'projects' => array_values((array) $v),
                default => (string) ($v ?? ''),
            };
        }

        return $form;
    }

    /** Form values back to stored values. */
    private function fromForm(array $form): array
    {
        $values = [];

        foreach ($this->schema()['fields'] as $name => $field) {
            $v = $form[$name] ?? null;
            $values[$name] = match ($field['type']) {
                'lines' => array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $v)), 'strlen')),
                'projects' => array_values(array_intersect(array_keys($this->projectOptions()), (array) $v)),
                default => trim((string) $v),
            };
        }

        return $values;
    }

    /**
     * Projects and automations need a stable key: tabs and the capability table refer to it.
     * Existing items keep theirs; new ones get one made from their name.
     */
    private function withKeys(array $items): array
    {
        $used = [];
        foreach ($items as $i => $item) {
            if (! empty($item['key']) && ! in_array($item['key'], $used, true)) {
                $used[] = $item['key'];
            } else {
                $items[$i]['key'] = null;
            }
        }

        foreach ($items as $i => $item) {
            if ($item['key'] === null) {
                $base = Str::slug($item['name'] ?? '') ?: 'item';
                $key = $base;
                for ($n = 2; in_array($key, $used, true); $n++) {
                    $key = $base.'-'.$n;
                }
                $used[] = $items[$i]['key'] = $key;
            }
        }

        return $items;
    }

    /** key => name of the systems in "Selected work", for the capability table. */
    private function projectOptions(): array
    {
        return collect(LandingContent::raw('projects'))->pluck('name', 'key')->all();
    }

    protected function rules(): array
    {
        $schema = $this->schema();
        $prefix = $schema['type'] === 'object' ? 'fields.' : 'items.*.';
        $rules = $schema['type'] === 'list' ? ['items' => 'array|min:1|max:50'] : [];

        foreach ($schema['fields'] as $name => $field) {
            $base = ($field['required'] ?? true) ? ['required'] : ['nullable'];

            $rules[$prefix.$name] = array_merge($base, match ($field['type']) {
                'textarea' => ['string', 'max:3000'],
                'lines' => ['string', 'max:6000'],
                'icon' => [Rule::in(Icons::OPTIONS)],
                'projects' => ['array'],
                default => ['string', 'max:255'],
            }, $field['rules'] ?? []);

            if ($field['type'] === 'projects') {
                $rules[$prefix.$name.'.*'] = [Rule::in(array_keys($this->projectOptions()))];
            }
        }

        return $rules;
    }

    protected function attributeNames(): array
    {
        $names = ['items' => 'items'];

        foreach ($this->schema()['fields'] as $name => $field) {
            $label = Str::lower($field['label']);
            $names["fields.$name"] = $label;

            foreach (array_keys($this->items) as $i) {
                $names["items.$i.$name"] = $label;
            }
        }

        return $names;
    }

    public function render()
    {
        $schema = $this->schema();

        // Long fields span both columns, and so does a lone short field (an FAQ question, say).
        $long = fn ($f) => in_array($f['type'], ['textarea', 'lines', 'projects'], true);
        $short = array_keys(array_filter($schema['fields'], fn ($f) => ! $long($f)));
        $wide = array_keys(array_filter($schema['fields'], $long));
        if (count($short) === 1) {
            $wide = array_merge($wide, $short);
        }

        return view('livewire.admin.landing.edit', [
            'schema' => $schema,
            'wide' => $wide,
            'customised' => LandingContent::isCustomised($this->section),
            'projectOptions' => $this->projectOptions(),
            // Items with only a few fields are always open; longer ones fold away.
            'collapsible' => count($schema['fields']) > 3,
        ])->title($schema['label'].' · Landing page');
    }
}
