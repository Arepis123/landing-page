<div class="max-w-5xl pb-24" x-data="unsavedChanges(['fields', 'items'])">
    <x-admin.header :heading="$schema['label']" :subheading="$schema['description']">
        <x-slot:before>
            <flux:button :href="route('admin.landing.index')" size="sm" variant="ghost" icon="arrow-left" inset="left" wire:navigate>Landing page</flux:button>
        </x-slot:before>
        <x-slot:actions>
            <flux:button href="{{ url('/').'#'.$schema['anchor'] }}" target="_blank" size="sm" icon="arrow-top-right-on-square">View on page</flux:button>
            @if ($customised)
                <flux:modal.trigger name="reset-section">
                    <flux:button size="sm" icon="arrow-uturn-left">Undo all edits</flux:button>
                </flux:modal.trigger>
            @endif
        </x-slot:actions>
    </x-admin.header>

    @if ($schema['type'] === 'object')
        <flux:card class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            @foreach ($schema['fields'] as $name => $field)
                @include('livewire.admin.landing.field', ['model' => "fields.$name", 'value' => $fields[$name] ?? null, 'wide' => in_array($name, $wide, true)])
            @endforeach
        </flux:card>
    @else
        {{-- Which items are open is kept here, per item, so it survives an item being drawn afresh. --}}
        <div class="flex flex-col gap-3" x-data="{ open: {} }" x-on:landing-open.window="$event.detail.uids.forEach(uid => open[uid] = true)">
            @foreach ($items as $i => $item)
                @php($title = trim($item[$schema['title']] ?? '') ?: 'New item')
                @php($uid = $item['_uid'])
                {{-- The key includes the position, so an item that moves is drawn afresh. Livewire would keep
                     a moved input bound to its old position as well, and typing would then change two items. --}}
                <flux:card wire:key="item-{{ $uid }}-{{ $i }}" class="p-0!">
                    <div class="flex items-center gap-3 px-4 py-3 sm:px-5">
                        @if ($collapsible)
                            <button type="button" x-on:click="open['{{ $uid }}'] = ! open['{{ $uid }}']" class="flex min-w-0 flex-1 items-center gap-3 text-start" :aria-expanded="!! open['{{ $uid }}']">
                                <flux:icon.chevron-right variant="micro" class="shrink-0 text-zinc-400 transition" x-bind:class="open['{{ $uid }}'] && 'rotate-90'" />
                                <flux:heading class="truncate">{{ $title }}</flux:heading>
                            </button>
                        @else
                            <flux:heading class="min-w-0 flex-1 truncate">{{ $i + 1 }}. {{ str($title)->limit(80) }}</flux:heading>
                        @endif
                        <x-admin.row-actions list="items" :index="$i" :count="count($items)" />
                    </div>
                    <div @if ($collapsible) x-show="open['{{ $uid }}']" x-cloak @endif class="grid grid-cols-1 gap-5 border-t border-zinc-200 px-4 py-5 sm:grid-cols-2 sm:px-5 dark:border-white/10">
                        @foreach ($schema['fields'] as $name => $field)
                            @include('livewire.admin.landing.field', ['model' => "items.$i.$name", 'value' => $item[$name] ?? null, 'wide' => in_array($name, $wide, true)])
                        @endforeach
                    </div>
                </flux:card>
            @endforeach

            <div>
                <flux:button wire:click="add" size="sm" icon="plus">Add item</flux:button>
            </div>
            <flux:error name="items" />
        </div>
    @endif

    {{-- Save bar --}}
    <div class="fixed inset-x-0 bottom-0 z-10 border-t border-zinc-200 bg-white/90 backdrop-blur lg:start-64 dark:border-white/10 dark:bg-zinc-900/90">
        <div class="mx-auto flex max-w-7xl items-center justify-end gap-3 px-6 py-3 lg:px-8">
            <flux:text size="sm" x-show="dirty" x-cloak>Unsaved changes</flux:text>
            <flux:button wire:click="save" variant="primary" icon="check">Save</flux:button>
        </div>
    </div>

    <flux:modal name="reset-section" class="max-w-sm">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Undo all edits to {{ $schema['label'] }}?</flux:heading>
                <flux:text class="mt-2">This section goes back to the content it was built with.</flux:text>
            </div>
            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button variant="ghost">Cancel</flux:button></flux:modal.close>
                <flux:button wire:click="resetToDefault" variant="danger">Undo edits</flux:button>
            </div>
        </div>
    </flux:modal>

    <x-admin.unsaved-changes save="save" />
</div>
