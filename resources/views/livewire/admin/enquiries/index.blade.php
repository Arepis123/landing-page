<div>
    <x-admin.header heading="Enquiries" subheading="Messages sent through the contact form on the landing page. Each one is also e-mailed to {{ config('site.email') }}.">
        <x-slot:actions>
            @if ($unread)
                <flux:button wire:click="markAllRead" size="sm" icon="envelope-open">Mark all as read</flux:button>
            @endif
        </x-slot:actions>
    </x-admin.header>

    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <flux:radio.group wire:model.live="filter" variant="segmented" size="sm">
            <flux:radio value="all" label="All" />
            <flux:radio value="unread" label="Unread ({{ $unread }})" />
        </flux:radio.group>

        <div class="sm:w-72">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="Search name, e-mail, message…" size="sm" clearable />
        </div>
    </div>

    @if ($enquiries->isEmpty())
        <flux:card class="py-12 text-center">
            <flux:icon.inbox class="mx-auto size-8 text-zinc-400" />
            <flux:heading class="mt-3">{{ $search !== '' || $filter !== 'all' ? 'No enquiries match' : 'No enquiries yet' }}</flux:heading>
            <flux:text class="mt-1">{{ $search !== '' || $filter !== 'all' ? 'Try another search or show all enquiries.' : 'They appear here as soon as someone uses the contact form.' }}</flux:text>
        </flux:card>
    @else
        <flux:table :paginate="$enquiries">
            <flux:table.columns>
                <flux:table.column>From</flux:table.column>
                <flux:table.column class="max-md:hidden">Needs</flux:table.column>
                <flux:table.column class="max-lg:hidden">Message</flux:table.column>
                <flux:table.column align="end">Received</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @foreach ($enquiries as $enquiry)
                    <flux:table.row :key="$enquiry->id">
                        <flux:table.cell>
                            <a href="{{ route('admin.enquiries.show', $enquiry) }}" wire:navigate class="flex items-center gap-3">
                                <span @class(['size-2 shrink-0 rounded-full', 'bg-brand-500' => $enquiry->isUnread(), 'bg-transparent' => ! $enquiry->isUnread()])>
                                    <span class="sr-only">{{ $enquiry->isUnread() ? 'Unread' : '' }}</span>
                                </span>
                                <span class="min-w-0">
                                    <span @class(['block truncate text-zinc-800 dark:text-white', 'font-semibold' => $enquiry->isUnread(), 'font-medium' => ! $enquiry->isUnread()])>{{ $enquiry->name }}</span>
                                    <span class="block truncate text-xs text-zinc-500">{{ $enquiry->company ?: $enquiry->email }}</span>
                                </span>
                            </a>
                        </flux:table.cell>
                        <flux:table.cell class="max-md:hidden">
                            <flux:badge size="sm" color="zinc">{{ $enquiry->service }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell class="max-w-md truncate max-lg:hidden">{{ str($enquiry->message)->squish()->limit(90) }}</flux:table.cell>
                        <flux:table.cell align="end" class="whitespace-nowrap">
                            <span title="{{ $enquiry->created_at->format('j M Y, g:i a') }}">{{ $enquiry->created_at->diffForHumans(short: true) }}</span>
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    @endif
</div>
