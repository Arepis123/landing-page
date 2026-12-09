<div class="pb-24" x-data="unsavedChanges(['name', 'slug', 'intro', 'isPublished', 'stage', 'modules', 'phases'])">
    <x-admin.header :heading="$page->name" subheading="Changes show on the client's page as soon as you save.">
        <x-slot:before>
            <flux:button :href="route('admin.progress.index')" size="sm" variant="ghost" icon="arrow-left" inset="left" wire:navigate>Progress pages</flux:button>
        </x-slot:before>
        <x-slot:actions>
            <flux:button :href="$page->url()" target="_blank" size="sm" icon="arrow-top-right-on-square">{{ $page->is_published ? 'View page' : 'Preview draft' }}</flux:button>
        </x-slot:actions>
    </x-admin.header>

    <div class="flex flex-col gap-6">
        {{-- Page details --}}
        <flux:card class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div>
                <flux:heading size="lg">Page</flux:heading>
                <flux:text class="mt-1">The title is "{{ $name ?: 'Name' }} progress report". The page is hidden until it is live.</flux:text>
            </div>
            <div class="flex flex-col gap-5 lg:col-span-2">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <flux:input wire:model="name" label="Client or project name" required />
                    <flux:field>
                        <flux:label>Link</flux:label>
                        <flux:input.group>
                            <flux:input.group.prefix>/progress/</flux:input.group.prefix>
                            <flux:input wire:model="slug" required />
                        </flux:input.group>
                        <flux:error name="slug" />
                    </flux:field>
                </div>
                <flux:textarea wire:model="intro" label="Introduction" rows="2" description:trailing="Shown under the title." />
                <flux:switch wire:model="isPublished" label="Live" description="When off, only signed-in admins can open the page." align="left" />
                @if ($page->is_published)
                    <flux:input :value="$page->url()" readonly copyable label="Link to share" />
                @endif
            </div>
        </flux:card>

        {{-- Modules --}}
        <flux:card>
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <flux:heading size="lg">Modules</flux:heading>
                    <flux:text class="mt-1">Each module has two figures: screen design (the prototype and its screens) and development. Drag a slider or type the number.</flux:text>
                </div>
                <flux:button wire:click="addModule" size="sm" icon="plus">Add module</flux:button>
            </div>

            <div class="mt-5 flex flex-wrap items-center justify-between gap-x-8 gap-y-3 rounded-lg bg-zinc-50 px-4 py-3 dark:bg-white/5">
                <div class="flex flex-wrap items-center gap-3">
                    <flux:text>Clients see first</flux:text>
                    <flux:radio.group wire:model="stage" variant="segmented" size="sm" aria-label="Clients see first">
                        @foreach ($stages as $s)
                            <flux:radio :value="$s->value">{{ $s->label() }}</flux:radio>
                        @endforeach
                    </flux:radio.group>
                </div>
                {{-- Worked out in the browser, so the averages follow the sliders as they move. --}}
                <flux:text x-data="{ average(key) { const m = $wire.modules; return m.length ? Math.round(m.reduce((sum, x) => sum + (Number(x[key]) || 0), 0) / m.length) : 0 } }">
                    Average of all modules:
                    @foreach ($stages as $s)
                        {{ str($s->label())->lower() }} <strong x-text="average('{{ $s->column() }}') + '%'">{{ $average($s) }}%</strong>@if (! $loop->last) ·@endif
                    @endforeach
                </flux:text>
            </div>

            <div class="mt-6 flex flex-col divide-y divide-zinc-200 dark:divide-white/10">
                @forelse ($modules as $i => $m)
                    {{-- The key includes the position, so a row that moves is drawn afresh. Livewire would keep
                         a moved input bound to its old position as well, and typing would then change two rows. --}}
                    <div wire:key="module-{{ $m['uid'] }}-{{ $i }}" class="grid grid-cols-1 gap-3 py-4 first:pt-0 last:pb-0 md:grid-cols-2 xl:grid-cols-[16rem_1fr_11rem_auto] xl:items-center">
                        <x-admin.icon-select wire:model.live="modules.{{ $i }}.icon" :value="$m['icon']" aria-label="Icon" />
                        <flux:input wire:model="modules.{{ $i }}.name" placeholder="Module name" aria-label="Module name" />
                        <flux:select wire:model="modules.{{ $i }}.status" aria-label="Status">
                            <flux:select.option value="">No badge</flux:select.option>
                            @foreach ($moduleStatuses as $status)
                                <flux:select.option :value="$status->value">{{ $status->label() }}</flux:select.option>
                            @endforeach
                        </flux:select>
                        <x-admin.row-actions list="modules" :index="$i" :count="count($modules)" label="module" />

                        {{-- Progress, under the name and status: per stage, the slider and the number edit the same value. --}}
                        <div class="grid grid-cols-1 gap-x-8 gap-y-4 md:col-span-2 lg:grid-cols-2 xl:col-span-3 xl:col-start-2">
                            @foreach ($stages as $s)
                                <flux:field>
                                    <flux:label>{{ $s->label() }}<span class="sr-only"> of {{ $m['name'] ?: 'this module' }}</span></flux:label>
                                    <div class="-mt-2 flex items-center gap-4">
                                        <flux:slider wire:model="modules.{{ $i }}.{{ $s->column() }}" min="0" max="100" big-step="10" />
                                        <div class="flex shrink-0 items-center gap-1.5">
                                            <flux:input wire:model="modules.{{ $i }}.{{ $s->column() }}" type="number" min="0" max="100" size="sm" class="max-w-18" aria-label="{{ $s->label() }} in percent" />
                                            <flux:text>%</flux:text>
                                        </div>
                                    </div>
                                </flux:field>
                            @endforeach
                        </div>

                        @if ($errors->hasAny(["modules.$i.name", "modules.$i.status", "modules.$i.design_percent", "modules.$i.percent"]))
                            <div class="md:col-span-2 xl:col-start-2">
                                @foreach (['name', 'status', 'design_percent', 'percent'] as $f)
                                    @error("modules.$i.$f") <flux:text size="sm" class="text-red-600! dark:text-red-400!">{{ $message }}</flux:text> @enderror
                                @endforeach
                            </div>
                        @endif
                    </div>
                @empty
                    <flux:text class="py-6 text-center">No modules yet.</flux:text>
                @endforelse
            </div>
        </flux:card>

        {{-- Roadmap --}}
        <flux:card>
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <flux:heading size="lg">Roadmap</flux:heading>
                    <flux:text class="mt-1">Steps from start to go-live. Mark one step as Current.</flux:text>
                </div>
                <flux:button wire:click="addPhase" size="sm" icon="plus">Add step</flux:button>
            </div>

            <div class="mt-6 flex flex-col gap-4">
                @forelse ($phases as $i => $p)
                    {{-- Keyed by position too: see the modules above. --}}
                    <div wire:key="phase-{{ $p['uid'] }}-{{ $i }}" class="rounded-xl border border-zinc-200 p-4 dark:border-white/10">
                        <div class="mb-4 flex items-center justify-between gap-3">
                            <flux:heading>Step {{ $i + 1 }}</flux:heading>
                            <x-admin.row-actions list="phases" :index="$i" :count="count($phases)" label="step" />
                        </div>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                            <div class="md:col-span-2">
                                <flux:input wire:model="phases.{{ $i }}.title" label="Title" />
                            </div>
                            <flux:input wire:model="phases.{{ $i }}.when_label" label="Date" placeholder="e.g. Completed · Dec 2026" />
                            <flux:select wire:model="phases.{{ $i }}.status" label="Status">
                                @foreach ($phaseStatuses as $status)
                                    <flux:select.option :value="$status->value">{{ $status->label() }}</flux:select.option>
                                @endforeach
                            </flux:select>
                            <x-admin.icon-select wire:model.live="phases.{{ $i }}.icon" :value="$p['icon']" label="Icon" />
                            <div class="md:col-span-2 xl:col-span-3">
                                <flux:textarea wire:model="phases.{{ $i }}.summary" label="Summary" rows="1" resize="vertical" placeholder="Optional. Small text under the date." />
                            </div>
                        </div>
                    </div>
                @empty
                    <flux:text class="py-6 text-center">No roadmap steps yet.</flux:text>
                @endforelse
            </div>
        </flux:card>

        {{-- Delete --}}
        <flux:card class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <flux:heading>Delete this page</flux:heading>
                <flux:text class="mt-1">The link stops working for the client straight away.</flux:text>
            </div>
            <flux:modal.trigger name="delete-page">
                <flux:button variant="danger" size="sm" icon="trash">Delete page</flux:button>
            </flux:modal.trigger>
        </flux:card>
    </div>

    {{-- Save bar --}}
    <div class="fixed inset-x-0 bottom-0 z-10 border-t border-zinc-200 bg-white/90 backdrop-blur lg:start-64 dark:border-white/10 dark:bg-zinc-900/90">
        <div class="mx-auto flex max-w-7xl items-center justify-end gap-3 px-6 py-3 lg:px-8">
            <flux:text size="sm" x-show="dirty" x-cloak>Unsaved changes</flux:text>
            <flux:button wire:click="save" variant="primary" icon="check">Save</flux:button>
        </div>
    </div>

    <flux:modal name="delete-page" class="max-w-sm">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Delete {{ $page->name }}?</flux:heading>
                <flux:text class="mt-2">The page, its modules and its roadmap are removed. This cannot be undone.</flux:text>
            </div>
            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button variant="ghost">Cancel</flux:button></flux:modal.close>
                {{-- The page is going away, so there is nothing to keep: leave without asking. --}}
                <flux:button wire:click="delete" x-on:click="leaving = true" variant="danger">Delete page</flux:button>
            </div>
        </div>
    </flux:modal>

    <x-admin.unsaved-changes save="save" />
</div>
