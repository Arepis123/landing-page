<flux:card class="space-y-6">
    <div>
        <flux:heading size="lg">Forgot your password?</flux:heading>
        <flux:text class="mt-1">Enter your e-mail and we will send you a link to choose a new one.</flux:text>
    </div>

    @if ($sent)
        <flux:callout icon="envelope" color="green">
            <flux:callout.heading>Check your e-mail</flux:callout.heading>
            <flux:callout.text>If {{ $email }} has an account, a link is on its way. It works for 60 minutes.</flux:callout.text>
        </flux:callout>
    @else
        <form wire:submit="send" class="space-y-5">
            <flux:input wire:model="email" type="email" label="E-mail" autocomplete="email" autofocus required />
            <flux:button type="submit" variant="primary" class="w-full">Send link</flux:button>
        </form>
    @endif

    <flux:text class="text-center text-sm">
        <flux:link :href="route('admin.login')" wire:navigate>Back to sign in</flux:link>
    </flux:text>
</flux:card>
