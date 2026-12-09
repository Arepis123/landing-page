<div>
    <x-admin.header :heading="'Welcome back, '.str(auth()->user()->name)->before(' ')" subheading="What's happening across the website." />

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['Unread enquiries', $unread, 'inbox', route('admin.enquiries.index', ['filter' => 'unread'])],
            ['Enquiries this month', $thisMonth, 'calendar-days', route('admin.enquiries.index')],
            ['Progress pages', $pages->count(), 'presentation-chart-line', route('admin.progress.index')],
            ['Team members', $team, 'users', route('admin.team')],
        ] as [$label, $value, $icon, $href])
            <a href="{{ $href }}" wire:navigate class="group">
                <flux:card size="sm" class="h-full transition group-hover:border-brand-500/50">
                    <div class="flex items-center justify-between gap-2">
                        <flux:text>{{ $label }}</flux:text>
                        <flux:icon :icon="$icon" variant="mini" class="text-brand-700 dark:text-brand-400" />
                    </div>
                    <flux:heading size="xl" class="mt-2">{{ $value }}</flux:heading>
                </flux:card>
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-5">
        <flux:card class="lg:col-span-3">
            <div class="flex items-center justify-between gap-3">
                <flux:heading size="lg">Latest enquiries</flux:heading>
                <flux:button :href="route('admin.enquiries.index')" size="sm" variant="ghost" icon:trailing="arrow-right" wire:navigate>All enquiries</flux:button>
            </div>

            <div class="mt-4 flex flex-col divide-y divide-zinc-200 dark:divide-white/10">
                @forelse ($latest as $enquiry)
                    <a href="{{ route('admin.enquiries.show', $enquiry) }}" wire:navigate class="-mx-2 flex items-start gap-3 rounded-lg px-2 py-3 hover:bg-zinc-50 dark:hover:bg-white/5">
                        <span @class(['mt-2 size-2 shrink-0 rounded-full', 'bg-brand-500' => $enquiry->isUnread(), 'bg-transparent' => ! $enquiry->isUnread()])></span>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-baseline justify-between gap-3">
                                <flux:heading class="truncate">{{ $enquiry->name }}@if ($enquiry->company) <span class="font-normal text-zinc-500">· {{ $enquiry->company }}</span>@endif</flux:heading>
                                <flux:text size="sm" class="shrink-0">{{ $enquiry->created_at->diffForHumans(short: true) }}</flux:text>
                            </div>
                            <flux:text size="sm" class="truncate">{{ $enquiry->service }}: {{ $enquiry->message }}</flux:text>
                        </div>
                    </a>
                @empty
                    <flux:text class="py-6 text-center">No enquiries yet. They appear here as soon as someone uses the contact form.</flux:text>
                @endforelse
            </div>
        </flux:card>

        <flux:card class="lg:col-span-2">
            <div class="flex items-center justify-between gap-3">
                <flux:heading size="lg">Client progress</flux:heading>
                <flux:button :href="route('admin.progress.index')" size="sm" variant="ghost" icon:trailing="arrow-right" wire:navigate>Manage</flux:button>
            </div>

            <div class="mt-4 flex flex-col gap-4">
                @forelse ($pages as $page)
                    <a href="{{ route('admin.progress.edit', $page->id) }}" wire:navigate class="-mx-2 flex flex-col gap-2 rounded-lg px-2 py-2 hover:bg-zinc-50 dark:hover:bg-white/5">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-2">
                                <flux:heading class="truncate">{{ $page->name }}</flux:heading>
                                @unless ($page->is_published)
                                    <flux:badge size="sm" color="zinc">Draft</flux:badge>
                                @endunless
                            </div>
                            <flux:text variant="strong">{{ $page->overall() }}%</flux:text>
                        </div>
                        <flux:progress :value="$page->overall()" />
                        <flux:text size="sm">{{ $page->stage->label() }} · updated {{ $page->updated_at->diffForHumans() }}</flux:text>
                    </a>
                @empty
                    <flux:text class="py-6 text-center">No progress pages yet.</flux:text>
                @endforelse
            </div>
        </flux:card>
    </div>
</div>
