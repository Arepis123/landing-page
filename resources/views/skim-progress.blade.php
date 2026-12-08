@php
    $site = config('site');

    /*
    |--------------------------------------------------------------------------
    | SKIM progress: edit this block to update the page
    |--------------------------------------------------------------------------
    */
    $updated = \Illuminate\Support\Carbon::parse('2026-12-08');

    // A module with no status shows no badge.
    $statuses = [
        'progress' => ['label' => 'In progress', 'color' => 'amber'],
    ];

    $modules = [
        ['name' => 'Contractor', 'icon' => 'building-office-2', 'status' => 'progress', 'progress' => 10],
        ['name' => 'Labour', 'icon' => 'user-group', 'status' => 'progress', 'progress' => 5],
        ['name' => 'Local Transfer', 'icon' => 'arrows-right-left', 'status' => null, 'progress' => 0],
        ['name' => 'VDR', 'icon' => 'identification', 'status' => null, 'progress' => 0],
        ['name' => 'G1G3', 'icon' => 'clipboard-document-list', 'status' => null, 'progress' => 0],
        ['name' => 'Renewal', 'icon' => 'arrow-path', 'status' => null, 'progress' => 0],
        ['name' => 'Finance', 'icon' => 'banknotes', 'status' => null, 'progress' => 0],
        ['name' => 'Report', 'icon' => 'chart-bar', 'status' => null, 'progress' => 0],
        ['name' => 'Configuration', 'icon' => 'cog-6-tooth', 'status' => null, 'progress' => 0],
    ];

    // Project phases. status: complete, current or incomplete. 'summary' is optional.
    $phases = [
        [
            'title' => 'Requirements and kick-off', 'when' => 'Completed · Dec 2026', 'status' => 'complete', 'icon' => 'flag',
            'summary' => 'Project charter',
        ],
        ['title' => 'Prototype, scope confirmation, and screen design', 'when' => 'In progress · Dec 2026', 'status' => 'current', 'icon' => 'squares-2x2'],
        ['title' => 'Build the remaining modules', 'when' => 'Target date to be confirmed', 'status' => 'incomplete', 'icon' => 'code-bracket'],
        ['title' => 'Data migration from the current SKIM', 'when' => 'Target date to be confirmed', 'status' => 'incomplete', 'icon' => 'circle-stack'],
        ['title' => 'User acceptance testing', 'when' => 'Target date to be confirmed', 'status' => 'incomplete', 'icon' => 'clipboard-document-check'],
        ['title' => 'Go-live and training', 'when' => 'Target date to be confirmed', 'status' => 'incomplete', 'icon' => 'rocket-launch'],
    ];
@endphp

<x-layouts.landing
    title="SKIM progress | {{ $site['name'] }}"
    description="Development progress for SKIM: roadmap and module progress."
    path="/skim-progress">

    {{-- ============ HEADER ============ --}}
    <header class="sticky top-0 z-50 border-b border-neutral-200/70 bg-white/75 backdrop-blur-xl dark:border-white/10 dark:bg-ink/70">
        <div class="mx-auto flex h-16 max-w-7xl items-center gap-3 px-4 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5" aria-label="{{ $site['name'] }} home">
                <x-landing.logo size="h-8" />
                <span class="text-[15px] font-semibold tracking-tight max-sm:hidden">Enigmatic<span class="text-neutral-400"> Solutions</span></span>
            </a>

            <flux:separator vertical class="mx-1 my-5 max-sm:hidden" />
            <flux:badge size="sm" color="amber" icon="presentation-chart-line">Client progress</flux:badge>

            <flux:spacer />

            <flux:button x-data x-on:click="$flux.dark = ! $flux.dark" variant="subtle" square size="sm" aria-label="Toggle dark mode">
                <flux:icon.moon variant="mini" class="dark:hidden" />
                <flux:icon.sun variant="mini" class="hidden dark:block" />
            </flux:button>
            <flux:button href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" variant="primary" size="sm" icon="chat-bubble-left-right">
                <span class="max-sm:hidden">Ask a question</span><span class="sm:hidden">Ask</span>
            </flux:button>
        </div>
    </header>

    <main class="relative isolate">
        {{-- Background: the landing page's grid and gold glow --}}
        <div class="bg-grid mask-radial absolute inset-x-0 top-0 -z-10 h-[36rem] text-neutral-900 dark:text-white"></div>
        <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[36rem] overflow-hidden">
            <div class="animate-aurora absolute -top-56 left-1/2 h-[34rem] w-[56rem] -translate-x-1/2 rounded-full blur-3xl" style="background: radial-gradient(closest-side, rgb(212 160 23 / .18), transparent)"></div>
        </div>

        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 pt-12 pb-20 sm:px-6 sm:pt-16 lg:px-8">

            {{-- ============ TITLE ============ --}}
            <section data-reveal class="flex flex-col gap-5 pb-4">
                <div class="flex flex-wrap items-center gap-2">
                    <flux:badge size="sm" color="zinc" icon="calendar-days">Updated {{ $updated->format('j M Y') }}</flux:badge>
                    <flux:badge size="sm" color="green">
                        <span class="me-1.5 inline-flex size-1.5 rounded-full bg-current"></span>Development active
                    </flux:badge>
                </div>
                <h1 class="text-4xl font-semibold tracking-tight text-balance sm:text-5xl">
                    SKIM <span class="font-display font-normal italic text-brand-700 dark:text-brand-400">progress report.</span>
                </h1>
                <div class="max-w-2xl">
                    <flux:text size="lg">Where the new SKIM stands and what comes next. Updated as work moves forward.</flux:text>
                </div>
            </section>

            {{-- ============ ROADMAP + MODULE PROGRESS ============ --}}
            <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <flux:card data-reveal>
                    <flux:card.header>
                        <flux:card.heading size="lg">Roadmap</flux:card.heading>
                        <flux:card.subheading>From requirements to go-live.</flux:card.subheading>
                    </flux:card.header>
                    <flux:card.body>
                        <flux:timeline align="start">
                            @foreach ($phases as $phase)
                                <flux:timeline.item :status="$phase['status']">
                                    <flux:timeline.indicator>
                                        @if ($phase['status'] === 'complete')
                                            <flux:icon.check variant="micro" />
                                        @else
                                            <flux:icon :icon="$phase['icon']" variant="micro" />
                                        @endif
                                    </flux:timeline.indicator>
                                    <flux:timeline.content>
                                        <div class="flex flex-col gap-0.5 pb-6">
                                            <flux:heading>{{ $phase['title'] }}</flux:heading>
                                            <flux:text size="sm">{{ $phase['when'] }}</flux:text>
                                            @if (! empty($phase['summary']))
                                                <flux:text size="sm">{{ $phase['summary'] }}</flux:text>
                                            @endif
                                        </div>
                                    </flux:timeline.content>
                                </flux:timeline.item>
                            @endforeach
                        </flux:timeline>
                    </flux:card.body>
                </flux:card>

                <flux:card data-reveal style="--delay:80ms" class="lg:col-span-2">
                    <flux:card.header>
                        <flux:card.heading size="lg">Module progress</flux:card.heading>
                        <flux:card.subheading>The nine modules of SKIM.</flux:card.subheading>
                    </flux:card.header>
                    <flux:card.body>
                        <div class="flex flex-col divide-y divide-neutral-200/70 dark:divide-white/10">
                            @foreach ($modules as $m)
                                <div class="grid grid-cols-[2.25rem_1fr_auto] items-center gap-x-3 gap-y-2 py-3 first:pt-0 last:pb-0 sm:grid-cols-[2.25rem_11rem_1fr_3rem]">
                                    <div class="grid size-9 place-items-center rounded-lg bg-brand-500/12 text-brand-700 dark:text-brand-400">
                                        <flux:icon :icon="$m['icon']" variant="mini" />
                                    </div>
                                    <div class="min-w-0">
                                        <flux:heading>{{ $m['name'] }}</flux:heading>
                                        @if ($m['status'])
                                            <flux:badge size="sm" :color="$statuses[$m['status']]['color']">{{ $statuses[$m['status']]['label'] }}</flux:badge>
                                        @endif
                                    </div>
                                    <div class="col-span-3 sm:col-span-1 max-sm:order-last">
                                        <flux:progress :value="$m['progress']" />
                                    </div>
                                    <div class="text-end">
                                        <flux:text variant="strong">{{ $m['progress'] }}%</flux:text>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </flux:card.body>
                </flux:card>
            </section>

            {{-- ============ QUESTIONS ============ --}}
            <section data-reveal class="pt-6">
                <flux:callout icon="chat-bubble-left-right" color="zinc">
                    <flux:callout.heading>Questions or feedback on this update?</flux:callout.heading>
                    <flux:callout.text>Reply on WhatsApp or e-mail and we will get back to you within one business day.</flux:callout.text>
                    <x-slot name="actions">
                        <flux:button href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" variant="primary" size="sm" icon="chat-bubble-left-right">WhatsApp</flux:button>
                        <flux:button href="mailto:{{ $site['email'] }}?subject={{ rawurlencode('SKIM progress') }}" size="sm" icon="envelope">E-mail</flux:button>
                    </x-slot>
                </flux:callout>
            </section>
        </div>
    </main>

    {{-- ============ FOOTER ============ --}}
    <footer class="border-t border-neutral-200 dark:border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-6 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                <x-landing.logo size="h-6" />
                <flux:text size="sm">Prepared by {{ $site['name'] }}</flux:text>
            </a>
            <flux:text size="sm">© {{ date('Y') }} {{ $site['name'] }} · SSM {{ $site['ssm'] }}</flux:text>
        </div>
    </footer>
</x-layouts.landing>
