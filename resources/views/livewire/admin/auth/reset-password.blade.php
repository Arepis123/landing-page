<flux:card class="space-y-6">
    <div>
        <flux:heading size="lg">{{ $invite ? 'Welcome! Set your password' : 'Choose a new password' }}</flux:heading>
        <flux:text class="mt-1">
            {{ $invite ? 'Choose a password to finish setting up your admin account.' : 'Pick something at least 10 characters long.' }}
        </flux:text>
    </div>

    <form wire:submit="save" class="space-y-5">
        <flux:input wire:model="email" type="email" label="E-mail" autocomplete="email" required />
        <flux:input wire:model="password" type="password" label="Password" description:trailing="At least 10 characters." autocomplete="new-password" viewable required />
        <flux:input wire:model="password_confirmation" type="password" label="Type it again" autocomplete="new-password" viewable required />

        <flux:button type="submit" variant="primary" class="w-full">{{ $invite ? 'Set password and sign in' : 'Save and sign in' }}</flux:button>
    </form>
</flux:card>
