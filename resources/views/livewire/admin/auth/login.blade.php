<flux:card class="space-y-6">
    <div>
        <flux:heading size="lg">Sign in to admin</flux:heading>
        <flux:text class="mt-1">Manage the website, enquiries and client progress pages.</flux:text>
    </div>

    <form wire:submit="login" class="space-y-5">
        <flux:input wire:model="email" type="email" label="E-mail" autocomplete="email" autofocus required />

        <flux:field>
            <div class="mb-3 flex items-center justify-between">
                <flux:label>Password</flux:label>
                <flux:link :href="route('admin.password.request')" variant="subtle" class="text-sm" wire:navigate>Forgot password?</flux:link>
            </div>
            <flux:input wire:model="password" type="password" autocomplete="current-password" viewable required />
            <flux:error name="password" />
        </flux:field>

        <flux:checkbox wire:model="remember" label="Keep me signed in on this device" />

        <flux:button type="submit" variant="primary" class="w-full">Sign in</flux:button>
    </form>
</flux:card>
