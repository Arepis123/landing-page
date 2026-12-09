<div>
    <x-admin.header heading="Landing page" subheading="Edit the content of {{ config('site.domain') }}, section by section. Layout and styling stay as designed.">
        <x-slot:actions>
            <flux:button href="{{ url('/') }}" target="_blank" size="sm" icon="arrow-top-right-on-square">View page</flux:button>
        </x-slot:actions>
    </x-admin.header>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($sections as $key => $section)
            <a href="{{ route('admin.landing.edit', $key) }}" wire:navigate class="group">
                <flux:card class="flex h-full flex-col gap-3 transition group-hover:border-brand-500/50">
                    <div class="flex items-start justify-between gap-3">
                        <div class="grid size-10 place-items-center rounded-lg bg-brand-500/12 text-brand-700 dark:text-brand-400">
                            <flux:icon :icon="$section['icon']" variant="mini" />
                        </div>
                        @if (\App\Support\LandingContent::isCustomised($key))
                            <flux:badge size="sm" color="amber">Edited</flux:badge>
                        @endif
                    </div>
                    <flux:heading size="lg">{{ $section['label'] }}</flux:heading>
                    <flux:text>{{ $section['description'] }}</flux:text>
                    @if ($section['type'] === 'list')
                        <flux:text size="sm" class="mt-auto">{{ count(\App\Support\LandingContent::raw($key)) }} items</flux:text>
                    @endif
                </flux:card>
            </a>
        @endforeach
    </div>

    <flux:callout icon="information-circle" color="zinc" class="mt-6">
        <flux:callout.text>
            The services section, headings and the sample dashboard are part of the design and are changed in code.
            In any text you can write <strong>{year}</strong> for the current year, <strong>{since}</strong> for the year in Company details, and <strong>{years}</strong> for the years since then.
        </flux:callout.text>
    </flux:callout>
</div>
