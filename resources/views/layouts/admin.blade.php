@php
    $user = auth()->user();
    $unread = \App\Models\Enquiry::unread()->count();

    $nav = [
        ['Dashboard', 'home', 'admin.dashboard', 'admin.dashboard', null],
        ['Enquiries', 'inbox', 'admin.enquiries.index', 'admin.enquiries.*', $unread ?: null],
        ['Progress pages', 'presentation-chart-line', 'admin.progress.index', 'admin.progress.*', null],
        ['Landing page', 'window', 'admin.landing.index', 'admin.landing.*', null],
        ['Company & card', 'identification', 'admin.company', 'admin.company', null],
        ['Team', 'users', 'admin.team', 'admin.team', null],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    @include('layouts.partials.head')
</head>
<body class="min-h-screen bg-white font-sans text-zinc-900 antialiased dark:bg-zinc-800 dark:text-zinc-100">
    <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:sidebar.header>
            <a href="{{ route('admin.dashboard') }}" wire:navigate class="flex items-center gap-2.5 px-2 py-1">
                <x-landing.logo size="h-7" />
                <span class="text-sm font-semibold tracking-tight">Enigmatic <span class="font-normal text-zinc-400">Admin</span></span>
            </a>
            <flux:sidebar.collapse class="lg:hidden" />
        </flux:sidebar.header>

        <flux:sidebar.nav>
            @foreach ($nav as [$label, $icon, $route, $pattern, $badge])
                <flux:sidebar.item :icon="$icon" :href="route($route)" :current="request()->routeIs($pattern)" :badge="$badge" wire:navigate>
                    {{ $label }}
                </flux:sidebar.item>
            @endforeach
        </flux:sidebar.nav>

        <flux:sidebar.spacer />

        <flux:sidebar.nav>
            <flux:sidebar.item icon="arrow-top-right-on-square" href="{{ url('/') }}" target="_blank">View website</flux:sidebar.item>
        </flux:sidebar.nav>

        <flux:dropdown position="top" align="start" class="max-lg:hidden">
            <flux:sidebar.profile :initials="$user->initials()" :name="$user->name" />
            @include('layouts.partials.user-menu')
        </flux:dropdown>
    </flux:sidebar>

    <flux:header class="border-b border-zinc-200 bg-zinc-50 lg:hidden dark:border-zinc-700 dark:bg-zinc-900">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
        <flux:spacer />
        <flux:dropdown position="bottom" align="end">
            <flux:profile :initials="$user->initials()" icon-trailing="chevron-down" />
            @include('layouts.partials.user-menu')
        </flux:dropdown>
    </flux:header>

    <flux:main container>
        {{ $slot }}
    </flux:main>

    @persist('toast')
        <flux:toast position="bottom end" />
    @endpersist

    @fluxScripts
</body>
</html>
