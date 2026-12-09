<div>
    <x-admin.header heading="Progress pages" subheading="A page per client showing their roadmap and module progress. Share the link with the client; search engines are kept away.">
        <x-slot:actions>
            <flux:modal.trigger name="new-page">
                <flux:button variant="primary" size="sm" icon="plus">New page</flux:button>
            </flux:modal.trigger>
        </x-slot:actions>
    </x-admin.header>

    @if ($pages->isEmpty())
        <flux:card class="py-12 text-center">
            <flux:icon.presentation-chart-line class="mx-auto size-8 text-zinc-400" />
            <flux:heading class="mt-3">No progress pages yet</flux:heading>
            <flux:text class="mt-1">Create one for each client project you want to report on.</flux:text>
        </flux:card>
    @else
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($pages as $page)
                <flux:card class="flex flex-col gap-4" wire:key="page-{{ $page->id }}">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <flux:heading size="lg" class="truncate">{{ $page->name }}</flux:heading>
                            <flux:text size="sm" class="truncate">/progress/{{ $page->slug }}</flux:text>
                        </div>
                        @if ($page->is_published)
                            <flux:badge size="sm" color="green">Live</flux:badge>
                        @else
                            <flux:badge size="sm" color="zinc">Draft</flux:badge>
                        @endif
                    </div>

                    <div class="flex items-center gap-3">
                        {{-- The figure clients see first: the page's stage. --}}
                        <flux:text size="sm" class="shrink-0">{{ $page->stage->label() }}</flux:text>
                        <div class="flex-1"><flux:progress :value="$page->overall()" /></div>
                        <flux:text variant="strong">{{ $page->overall() }}%</flux:text>
                    </div>

                    <flux:text size="sm">{{ $page->modules_count }} {{ str('module')->plural($page->modules_count) }} · updated {{ $page->updated_at->diffForHumans() }}</flux:text>

                    <div class="mt-auto flex gap-2">
                        <flux:button :href="route('admin.progress.edit', $page->id)" size="sm" variant="primary" icon="pencil-square" wire:navigate>Edit</flux:button>
                        <flux:button :href="$page->url()" target="_blank" size="sm" icon="arrow-top-right-on-square">View</flux:button>
                    </div>
                </flux:card>
            @endforeach
        </div>
    @endif

    <flux:modal name="new-page" class="w-full max-w-md">
        <form wire:submit="create" class="space-y-6">
            <div>
                <flux:heading size="lg">New progress page</flux:heading>
                <flux:text class="mt-2">It starts as a draft with a standard roadmap, so you can fill it in before sharing the link.</flux:text>
            </div>

            <flux:input wire:model.live.debounce.250ms="name" label="Client or project name" placeholder="e.g. SKIM" required />

            <flux:field>
                <flux:label>Link</flux:label>
                <flux:input.group>
                    <flux:input.group.prefix>/progress/</flux:input.group.prefix>
                    <flux:input wire:model.live.debounce.250ms="slug" required />
                </flux:input.group>
                <flux:error name="slug" />
            </flux:field>

            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button variant="ghost">Cancel</flux:button></flux:modal.close>
                <flux:button type="submit" variant="primary">Create page</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
