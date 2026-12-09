<div class="max-w-3xl" x-data="unsavedChanges(['name', 'email', 'password', 'password_confirmation'])">
    <x-admin.header heading="Your account" />

    <div class="flex flex-col gap-6">
        <flux:card>
            <form wire:submit="saveProfile" class="space-y-5">
                <flux:heading size="lg">Details</flux:heading>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <flux:input wire:model="name" label="Name" required />
                    <flux:input wire:model="email" type="email" label="E-mail" description:trailing="You sign in with this." required />
                </div>
                <div class="flex items-center gap-3">
                    <flux:button type="submit" variant="primary" size="sm">Save details</flux:button>
                    <flux:text size="sm" x-show="changed('name', 'email')" x-cloak>Unsaved changes</flux:text>
                </div>
            </form>
        </flux:card>

        <flux:card>
            <form wire:submit="savePassword" class="space-y-5">
                <flux:heading size="lg">Password</flux:heading>
                <flux:input wire:model="current_password" type="password" label="Current password" autocomplete="current-password" viewable required />
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <flux:input wire:model="password" type="password" label="New password" description:trailing="At least 10 characters." autocomplete="new-password" viewable required />
                    <flux:input wire:model="password_confirmation" type="password" label="Type it again" autocomplete="new-password" viewable required />
                </div>
                <div class="flex items-center gap-3">
                    <flux:button type="submit" variant="primary" size="sm">Change password</flux:button>
                    <flux:text size="sm" x-show="changed('password', 'password_confirmation')" x-cloak>Unsaved changes</flux:text>
                </div>
            </form>
        </flux:card>

        <flux:card class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <flux:heading>Appearance</flux:heading>
                <flux:text class="mt-1">Applies to this browser.</flux:text>
            </div>
            <flux:radio.group x-data variant="segmented" x-model="$flux.appearance" size="sm">
                <flux:radio value="light" icon="sun">Light</flux:radio>
                <flux:radio value="dark" icon="moon">Dark</flux:radio>
                <flux:radio value="system" icon="computer-desktop">System</flux:radio>
            </flux:radio.group>
        </flux:card>
    </div>

    <x-admin.unsaved-changes />
</div>
