<!DOCTYPE html>
<html lang="en">
<head>
    @include('layouts.partials.head')
</head>
<body class="min-h-screen bg-white font-sans text-zinc-900 antialiased dark:bg-ink dark:text-zinc-100">
    <main class="relative isolate flex min-h-svh flex-col items-center justify-center px-4 py-12">
        <div class="bg-grid mask-radial absolute inset-0 -z-10 text-neutral-900 dark:text-white"></div>
        <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[30rem] overflow-hidden">
            <div class="absolute -top-56 left-1/2 h-[30rem] w-[48rem] -translate-x-1/2 rounded-full blur-3xl" style="background: radial-gradient(closest-side, rgb(212 160 23 / .16), transparent)"></div>
        </div>

        <a href="{{ url('/') }}" class="mb-8 flex items-center gap-2.5" aria-label="{{ config('site.name') }} home">
            <x-landing.logo size="h-9" />
            <span class="text-base font-semibold tracking-tight">Enigmatic<span class="text-neutral-400"> Solutions</span></span>
        </a>

        <div class="w-full max-w-sm">
            {{ $slot }}
        </div>
    </main>

    @persist('toast')
        <flux:toast position="bottom end" />
    @endpersist

    @fluxScripts
</body>
</html>
