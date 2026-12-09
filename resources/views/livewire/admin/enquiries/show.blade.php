@php
    $e = $enquiry;
    $subject = rawurlencode('Re: your enquiry to '.config('site.name'));
@endphp
<div class="max-w-4xl">
    <x-admin.header :heading="$e->name" :subheading="'Received '.$e->created_at->format('l, j M Y \a\t g:i a')">
        <x-slot:before>
            <flux:button :href="route('admin.enquiries.index')" size="sm" variant="ghost" icon="arrow-left" inset="left" wire:navigate>Enquiries</flux:button>
        </x-slot:before>
        <x-slot:actions>
            <flux:button href="mailto:{{ $e->email }}?subject={{ $subject }}" variant="primary" size="sm" icon="envelope">Reply by e-mail</flux:button>
            @if ($e->whatsappUrl())
                <flux:button :href="$e->whatsappUrl()" target="_blank" size="sm" icon="chat-bubble-left-right">WhatsApp</flux:button>
            @endif
            <flux:dropdown align="end">
                <flux:button size="sm" icon="ellipsis-horizontal" aria-label="More actions" />
                <flux:menu>
                    <flux:menu.item wire:click="markUnread" icon="envelope">Mark as unread</flux:menu.item>
                    <flux:modal.trigger name="delete-enquiry">
                        <flux:menu.item icon="trash" variant="danger">Delete</flux:menu.item>
                    </flux:modal.trigger>
                </flux:menu>
            </flux:dropdown>
        </x-slot:actions>
    </x-admin.header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <flux:card class="lg:col-span-2">
            <flux:badge size="sm" color="amber">{{ $e->service }}</flux:badge>
            <div class="mt-4 whitespace-pre-line text-zinc-700 dark:text-zinc-200">{{ $e->message }}</div>
        </flux:card>

        <flux:card>
            <dl class="flex flex-col gap-4 text-sm">
                @foreach (array_filter([
                    'E-mail' => $e->email,
                    'Phone' => $e->phone,
                    'Company' => $e->company,
                    'Budget' => $e->budget,
                ]) as $label => $value)
                    <div>
                        <dt class="text-xs tracking-wide text-zinc-500 uppercase">{{ $label }}</dt>
                        <dd class="mt-0.5 font-medium break-words text-zinc-800 dark:text-white">
                            @if ($label === 'E-mail')
                                <flux:link href="mailto:{{ $value }}?subject={{ $subject }}">{{ $value }}</flux:link>
                            @elseif ($label === 'Phone')
                                <flux:link href="tel:{{ preg_replace('/[^\d+]/', '', $value) }}">{{ $value }}</flux:link>
                            @else
                                {{ $value }}
                            @endif
                        </dd>
                    </div>
                @endforeach
            </dl>
        </flux:card>
    </div>

    <flux:modal name="delete-enquiry" class="max-w-sm">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Delete this enquiry?</flux:heading>
                <flux:text class="mt-2">The message from {{ $e->name }} is removed from admin. The copy in your e-mail inbox stays.</flux:text>
            </div>
            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button variant="ghost">Cancel</flux:button></flux:modal.close>
                <flux:button wire:click="delete" variant="danger">Delete</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
