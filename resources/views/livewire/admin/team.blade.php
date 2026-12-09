<div class="max-w-4xl">
    <x-admin.header heading="Team" subheading="Everyone listed here can sign in and manage the whole site.">
        <x-slot:actions>
            <flux:modal.trigger name="invite">
                <flux:button variant="primary" size="sm" icon="plus">Invite someone</flux:button>
            </flux:modal.trigger>
        </x-slot:actions>
    </x-admin.header>

    @if ($inviteLink)
        <flux:callout icon="link" :color="$inviteEmailed ? 'zinc' : 'amber'" class="mb-6">
            <flux:callout.heading>{{ $inviteEmailed ? "Invitation e-mailed to {$invitedName}" : "Send {$invitedName} this link yourself" }}</flux:callout.heading>
            <flux:callout.text>
                {{ $inviteEmailed ? 'You can also send them this link directly, for example on WhatsApp.' : 'The invitation e-mail could not be sent. Copy this link and send it on WhatsApp or another way.' }} It works for 7 days.
            </flux:callout.text>
            <div class="mt-3"><flux:input :value="$inviteLink" readonly copyable size="sm" /></div>
        </flux:callout>
    @endif

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Name</flux:table.column>
            <flux:table.column class="max-sm:hidden">Last signed in</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @foreach ($users as $user)
                <flux:table.row :key="$user->id">
                    <flux:table.cell>
                        <div class="flex items-center gap-3">
                            <flux:avatar size="sm" :initials="$user->initials()" />
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-zinc-800 dark:text-white">{{ $user->name }}</span>
                                    @if ($user->is(auth()->user()))
                                        <flux:badge size="sm" color="zinc">You</flux:badge>
                                    @elseif ($user->isPending())
                                        <flux:badge size="sm" color="amber">Invited</flux:badge>
                                    @endif
                                </div>
                                <div class="truncate text-xs text-zinc-500">{{ $user->email }}</div>
                            </div>
                        </div>
                    </flux:table.cell>
                    <flux:table.cell class="max-sm:hidden">
                        {{ $user->last_login_at?->diffForHumans() ?? ($user->isPending() ? 'Not yet' : '—') }}
                    </flux:table.cell>
                    <flux:table.cell align="end">
                        @unless ($user->is(auth()->user()))
                            <flux:dropdown align="end">
                                <flux:button size="sm" variant="ghost" icon="ellipsis-horizontal" aria-label="Actions for {{ $user->name }}" />
                                <flux:menu>
                                    @if ($user->isPending())
                                        <flux:menu.item wire:click="resend({{ $user->id }})" icon="paper-airplane">Send invitation again</flux:menu.item>
                                    @endif
                                    <flux:menu.item wire:click="remove({{ $user->id }})" wire:confirm="Remove {{ $user->name }}? They will no longer be able to sign in." icon="trash" variant="danger">Remove from team</flux:menu.item>
                                </flux:menu>
                            </flux:dropdown>
                        @endunless
                    </flux:table.cell>
                </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>

    <flux:modal name="invite" class="w-full max-w-md">
        <form wire:submit="invite" class="space-y-6">
            <div>
                <flux:heading size="lg">Invite someone</flux:heading>
                <flux:text class="mt-2">They get an e-mail with a link to choose a password. The link works for 7 days.</flux:text>
            </div>
            <flux:input wire:model="name" label="Name" required />
            <flux:input wire:model="email" type="email" label="E-mail" required />
            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button variant="ghost">Cancel</flux:button></flux:modal.close>
                <flux:button type="submit" variant="primary">Send invitation</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
