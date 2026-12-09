<flux:menu>
    <div class="px-2 py-1.5">
        <flux:heading>{{ auth()->user()->name }}</flux:heading>
        <flux:text size="sm" class="truncate">{{ auth()->user()->email }}</flux:text>
    </div>
    <flux:menu.separator />
    <flux:menu.item :href="route('admin.account')" icon="user-circle" wire:navigate>Your account</flux:menu.item>
    <flux:menu.item x-on:click="$flux.dark = ! $flux.dark" icon="moon">Dark mode on or off</flux:menu.item>
    <flux:menu.separator />
    <form method="POST" action="{{ route('admin.logout') }}" class="w-full">
        @csrf
        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">Sign out</flux:menu.item>
    </form>
</flux:menu>
