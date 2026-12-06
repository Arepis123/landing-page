@php
    $site = config('site');

    /*
    |--------------------------------------------------------------------------
    | SKIM 2.0 progress: edit this block to update the page
    |--------------------------------------------------------------------------
    | Overall progress, the module counts and the status breakdown are worked
    | out from $modules, so only the figures below need changing.
    */
    $updated = \Illuminate\Support\Carbon::parse('2026-12-07');

    $statuses = [
        'review' => ['label' => 'Ready for review', 'color' => 'green'],
        'progress' => ['label' => 'In progress', 'color' => 'amber'],
        'started' => ['label' => 'Groundwork done', 'color' => 'blue'],
        'planned' => ['label' => 'Not started', 'color' => 'zinc'],
    ];

    $modules = [
        [
            'name' => 'Contractor', 'icon' => 'building-office-2', 'status' => 'review', 'progress' => 90,
            'summary' => 'Register contractors and manage their status, membership, special passes, workers and documents.',
            'done' => [
                'Contractor list with search, filters, saved views and sorting',
                'Details page with status, membership, special pass, workers and documents tabs',
                'Bulk status change by ticking contractors or uploading a CSV or Excel file',
                'Special pass applications for several workers, with approval and warning letters',
                'Membership renewal e-mails, with renewal history',
                'Daily check that suspends contractors with an expired worker permit',
            ],
            'next' => 'Walkthrough with your team, then final adjustments',
        ],
        [
            'name' => 'Labour', 'icon' => 'user-group', 'status' => 'progress', 'progress' => 75,
            'summary' => 'Foreign worker records across all contractors, from status changes to leave.',
            'done' => [
                'Labour list across all contractors with search, filters and sorting',
                'Worker profile with overview, biodata, skill, employment and documents tabs',
                'Document uploads that keep every earlier version',
                'Bulk status change by ticking workers or uploading a file',
                'Leave applications with travel details, management approval and an immigration letter',
            ],
            'next' => 'Confirm worker statuses, trades and document types, then finish the profile',
        ],
        [
            'name' => 'Local Transfer', 'icon' => 'arrows-right-left', 'status' => 'started', 'progress' => 20,
            'summary' => 'Move workers from one contractor to another.',
            'done' => [
                'Transfer records and draft workflow stages set up',
                'Transfers counted on the management dashboard',
                'Transfer approvals routed to management',
            ],
            'next' => 'Confirm the transfer stages, then build the application screens',
        ],
        [
            'name' => 'VDR', 'icon' => 'identification', 'status' => 'started', 'progress' => 15,
            'summary' => 'Applications to bring in new foreign workers: visa, arrival and work permit.',
            'done' => [
                'VDR records and draft workflow stages set up',
                'VDR pipeline shown on the management dashboard',
            ],
            'next' => 'Confirm the VDR stages, then build the application screens',
        ],
        [
            'name' => 'G1G3', 'icon' => 'clipboard-document-list', 'status' => 'planned', 'progress' => 0,
            'summary' => 'G1G3 worker applications.',
            'done' => [],
            'next' => 'Requirements session with your team',
        ],
        [
            'name' => 'Renewal', 'icon' => 'arrow-path', 'status' => 'started', 'progress' => 15,
            'summary' => 'Work permit and pass renewals.',
            'done' => [
                'Permit renewal records and draft workflow stages set up',
                'Renewal pipeline and overdue count on the management dashboard',
            ],
            'next' => 'Confirm the renewal stages, then build the application screens',
        ],
        [
            'name' => 'Finance', 'icon' => 'banknotes', 'status' => 'planned', 'progress' => 0,
            'summary' => 'Fees, payments and finance records.',
            'done' => [],
            'next' => 'Requirements session with your team',
        ],
        [
            'name' => 'Report', 'icon' => 'chart-bar', 'status' => 'planned', 'progress' => 0,
            'summary' => 'Reports for management, with export to PDF and Excel.',
            'done' => [],
            'next' => 'Agree the list of reports with your team',
        ],
        [
            'name' => 'Administration', 'icon' => 'cog-6-tooth', 'status' => 'started', 'progress' => 15,
            'summary' => 'Users, system configuration and activity logs, for super admins.',
            'done' => [
                'Three roles (staff, management, super admin), each with its own menu and access',
                'Management can open contractor and labour details, view only',
            ],
            'next' => 'User management, configuration and activity log screens',
        ],
    ];

    // Project phases. status: complete, current or incomplete.
    $phases = [
        ['title' => 'Requirements and kick-off', 'when' => 'Completed', 'status' => 'complete', 'icon' => 'flag'],
        ['title' => 'Prototype and screen design', 'when' => 'In progress · Dec 2026', 'status' => 'current', 'icon' => 'squares-2x2'],
        ['title' => 'Build the remaining modules', 'when' => 'Target date to be confirmed', 'status' => 'incomplete', 'icon' => 'code-bracket'],
        ['title' => 'Data migration from the current SKIM', 'when' => 'Target date to be confirmed', 'status' => 'incomplete', 'icon' => 'circle-stack'],
        ['title' => 'User acceptance testing', 'when' => 'Target date to be confirmed', 'status' => 'incomplete', 'icon' => 'clipboard-document-check'],
        ['title' => 'Go-live and training', 'when' => 'Target date to be confirmed', 'status' => 'incomplete', 'icon' => 'rocket-launch'],
    ];

    $screens = 15;
    $letters = 2;

    // Automated tests by area. Colours are Flux chart colours; 'dot' is the matching legend dot.
    $tests = [
        ['label' => 'Contractor', 'total' => 50, 'color' => 'amber', 'dot' => 'bg-amber-500'],
        ['label' => 'Access and roles', 'total' => 16, 'color' => 'sky', 'dot' => 'bg-sky-500'],
        ['label' => 'Labour', 'total' => 14, 'color' => 'violet', 'dot' => 'bg-violet-500'],
        ['label' => 'Notifications', 'total' => 12, 'color' => 'emerald', 'dot' => 'bg-emerald-500'],
        ['label' => 'Profile and settings', 'total' => 12, 'color' => 'rose', 'dot' => 'bg-rose-500'],
        ['label' => 'Search', 'total' => 9, 'color' => 'cyan', 'dot' => 'bg-cyan-500'],
        ['label' => 'Dashboard and other', 'total' => 3, 'color' => 'indigo', 'dot' => 'bg-indigo-500'],
    ];

    // Decisions: still open with the client, and already confirmed.
    $pending = [
        ['Worker status list', 'Only Active and Inactive are set up for now.'],
        ['CIDB construction trade list', 'Used on the worker skill tab. A draft list is in place.'],
        ['Worker document types', 'Draft: photo, work permit, passport, contract, FOMEMA, entry record, Green Card, SKK and others.'],
        ['VDR application stages', 'Draft: submitted, visa approved, arrived, permit issued.'],
        ['Permit renewal stages', 'Draft: submitted, with Immigration, renewed.'],
        ['Local transfer stages', 'Draft: requested, approved and moving, transferred.'],
        ['Overdue targets', 'When an open application counts as overdue. Draft: VDR 60 days, renewal 14 days, transfer 10 days.'],
    ];
    $confirmed = [
        ['2026-12-07', 'Work permit (PLKS) number is "EP" followed by 18 characters'],
        ['2026-12-07', 'Leave: staff apply, management approve or reject'],
        ['2026-12-07', 'Approval requests go to every management user, and the first decision closes the request'],
        ['2026-12-07', 'Management can open contractor and labour details, view only'],
        ['2026-12-07', 'Documents filed under Others: Visa, Death Certificate, Police Report, Cancel Permit'],
        ['2026-12-06', 'Which worker substatuses count as inactive'],
    ];

    // Recent updates, newest first.
    $updates = [
        ['2026-12-07', [
            'Worker profile with five tabs, and document uploads that keep every version',
            'Notifications bell and approvals inbox: leave, special pass and transfer requests go to management',
            'Search remembers your recently viewed records',
        ]],
        ['2026-12-06', [
            'Labour module: labour list, bulk status change, and leave applications with an immigration letter',
            'Management dashboard with VDR, permit renewal and local transfer pipelines',
            'Contractor membership renewals with reminder e-mails, and special pass approval letters',
        ]],
        ['2026-12-05', [
            'Contractor module: list, details, directors, HQ address, CIDB grades and documents',
            'Special pass applications covering several workers',
            'Sign-in with three roles, profile photo and notification settings',
        ]],
    ];

    // Built once and shared by every module.
    $foundation = [
        ['shield-check', 'Sign-in with staff, management and super admin roles'],
        ['presentation-chart-line', 'Management dashboard: workforce, operation pipelines and alerts'],
        ['magnifying-glass', 'Search anything with ⌘K: passport no., company name or reference no.'],
        ['bell-alert', 'Notifications, approvals inbox and daily alerts'],
        ['printer', 'Printable letters for special passes and leave'],
        ['device-phone-mobile', 'Light and dark mode, usable on phones and tablets'],
    ];

    /* ---------- Worked out from the data above ---------- */
    $overall = (int) round(collect($modules)->avg('progress'));
    $underway = collect($modules)->where('status', '!=', 'planned')->count();
    $byStatus = collect($statuses)->map(fn ($s, $key) => collect($modules)->where('status', $key)->count());
    $testTotal = array_sum(array_column($tests, 'total'));
    $currentPhase = collect($phases)->search(fn ($p) => $p['status'] === 'current');
@endphp

<x-layouts.landing
    title="SKIM 2.0 progress | {{ $site['name'] }}"
    description="Development progress for SKIM 2.0: modules, roadmap, recent updates and decisions."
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
            <section data-reveal class="grid grid-cols-1 items-end gap-6 pb-4 lg:grid-cols-[1fr_22rem]">
                <div class="flex flex-col gap-5">
                    <div class="flex flex-wrap items-center gap-2">
                        <flux:badge size="sm" color="zinc" icon="calendar-days">Updated {{ $updated->format('j M Y') }}</flux:badge>
                        <flux:badge size="sm" color="green">
                            <span class="me-1.5 inline-flex size-1.5 rounded-full bg-current"></span>Development active
                        </flux:badge>
                    </div>
                    <h1 class="text-4xl font-semibold tracking-tight text-balance sm:text-5xl">
                        SKIM 2.0 <span class="font-display font-normal italic text-brand-700 dark:text-brand-400">progress report.</span>
                    </h1>
                    <div class="max-w-2xl">
                        <flux:text size="lg">Where the new SKIM stands: what is built, what comes next, and what we need from your team. Updated as work moves forward.</flux:text>
                    </div>
                </div>

                <flux:card size="sm">
                    <div class="flex flex-col gap-3">
                        <div class="flex items-center justify-between gap-3">
                            <flux:text>Current phase</flux:text>
                            <flux:badge size="sm" color="amber">Phase {{ $currentPhase + 1 }} of {{ count($phases) }}</flux:badge>
                        </div>
                        <flux:heading size="lg">{{ $phases[$currentPhase]['title'] }}</flux:heading>
                        <flux:text size="sm">Every module is first built as a working prototype for your team to try before it is finalised.</flux:text>
                    </div>
                </flux:card>
            </section>

            {{-- ============ KEY FIGURES ============ --}}
            <section aria-label="Key figures" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <flux:card size="sm" data-reveal>
                    <div class="flex h-full flex-col gap-3">
                        <div class="flex items-center justify-between gap-2">
                            <flux:text>Overall progress</flux:text>
                            <flux:icon.chart-pie variant="mini" class="text-brand-700 dark:text-brand-400" />
                        </div>
                        <flux:heading size="xl"><span x-data="numberTicker({{ $overall }})" x-text="display">{{ $overall }}</span>%</flux:heading>
                        <div class="mt-auto"><flux:progress :value="$overall" /></div>
                    </div>
                </flux:card>

                <flux:card size="sm" data-reveal style="--delay:60ms">
                    <div class="flex h-full flex-col gap-3">
                        <div class="flex items-center justify-between gap-2">
                            <flux:text>Modules underway</flux:text>
                            <flux:icon.squares-2x2 variant="mini" class="text-brand-700 dark:text-brand-400" />
                        </div>
                        <flux:heading size="xl">{{ $underway }} <span class="text-neutral-400">/ {{ count($modules) }}</span></flux:heading>
                        <div class="mt-auto"><flux:text size="sm">{{ $byStatus['review'] }} ready for review · {{ $byStatus['progress'] }} in progress</flux:text></div>
                    </div>
                </flux:card>

                <flux:card size="sm" data-reveal style="--delay:120ms">
                    <div class="flex h-full flex-col gap-3">
                        <div class="flex items-center justify-between gap-2">
                            <flux:text>Screens built</flux:text>
                            <flux:icon.window variant="mini" class="text-brand-700 dark:text-brand-400" />
                        </div>
                        <flux:heading size="xl"><span x-data="numberTicker({{ $screens }})" x-text="display">{{ $screens }}</span></flux:heading>
                        <div class="mt-auto"><flux:text size="sm">Plus {{ $letters }} printable letters</flux:text></div>
                    </div>
                </flux:card>

                <flux:card size="sm" data-reveal style="--delay:180ms">
                    <div class="flex h-full flex-col gap-3">
                        <div class="flex items-center justify-between gap-2">
                            <flux:text>Automated checks</flux:text>
                            <flux:icon.beaker variant="mini" class="text-brand-700 dark:text-brand-400" />
                        </div>
                        <flux:heading size="xl"><span x-data="numberTicker({{ $testTotal }})" x-text="display">{{ $testTotal }}</span> tests</flux:heading>
                        <div class="mt-auto"><flux:badge size="sm" color="green" icon="check-circle">All passing</flux:badge></div>
                    </div>
                </flux:card>
            </section>

            {{-- ============ ROADMAP + MODULE OVERVIEW ============ --}}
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
                        <flux:card.subheading>The nine modules of SKIM 2.0.</flux:card.subheading>
                        <flux:card.actions>
                            <flux:button href="#modules" size="sm" variant="ghost" icon:trailing="arrow-down">Details</flux:button>
                        </flux:card.actions>
                    </flux:card.header>
                    <flux:card.body>
                        <div class="flex flex-col divide-y divide-neutral-200/70 dark:divide-white/10">
                            @foreach ($modules as $i => $m)
                                @php($status = $statuses[$m['status']])
                                <div class="grid grid-cols-[2.25rem_1fr_auto] items-center gap-x-3 gap-y-2 py-3 first:pt-0 last:pb-0 sm:grid-cols-[2.25rem_11rem_1fr_3rem]">
                                    <div class="grid size-9 place-items-center rounded-lg bg-brand-500/12 text-brand-700 dark:text-brand-400">
                                        <flux:icon :icon="$m['icon']" variant="mini" />
                                    </div>
                                    <div class="min-w-0">
                                        <flux:heading>{{ $m['name'] }}</flux:heading>
                                        <flux:badge size="sm" :color="$status['color']">{{ $status['label'] }}</flux:badge>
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

            {{-- ============ DECISIONS + TESTS ============ --}}
            <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <flux:card data-reveal class="lg:col-span-2">
                    <flux:card.header>
                        <flux:card.heading size="lg">Decisions</flux:card.heading>
                        <flux:card.subheading>Draft values are in place so work can continue. Confirming them lets us finish each module.</flux:card.subheading>
                    </flux:card.header>
                    <flux:card.body>
                        <flux:tab.group>
                            <flux:tabs variant="segmented">
                                <flux:tab name="pending" icon="clock">To confirm ({{ count($pending) }})</flux:tab>
                                <flux:tab name="confirmed" icon="check-circle">Confirmed ({{ count($confirmed) }})</flux:tab>
                            </flux:tabs>

                            <flux:tab.panel name="pending">
                                <div class="flex flex-col divide-y divide-neutral-200/70 dark:divide-white/10">
                                    @foreach ($pending as [$item, $note])
                                        <div class="flex items-start gap-3 py-3 first:pt-0 last:pb-0">
                                            <flux:icon.question-mark-circle variant="mini" class="shrink-0 text-amber-500 dark:text-amber-400" />
                                            <div class="flex min-w-0 flex-1 flex-col gap-1 sm:flex-row sm:items-start sm:justify-between sm:gap-4">
                                                <div class="flex min-w-0 flex-col gap-0.5">
                                                    <flux:text variant="strong">{{ $item }}</flux:text>
                                                    <flux:text size="sm">{{ $note }}</flux:text>
                                                </div>
                                                <div class="shrink-0"><flux:badge size="sm" color="amber">Draft in use</flux:badge></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </flux:tab.panel>

                            <flux:tab.panel name="confirmed">
                                <div class="flex flex-col divide-y divide-neutral-200/70 dark:divide-white/10">
                                    @foreach ($confirmed as [$date, $item])
                                        <div class="flex items-start gap-3 py-3 first:pt-0 last:pb-0">
                                            <flux:icon.check-circle variant="mini" class="shrink-0 text-green-600 dark:text-green-400" />
                                            <div class="flex min-w-0 flex-1 flex-col gap-1 sm:flex-row sm:items-start sm:justify-between sm:gap-4">
                                                <flux:text variant="strong">{{ $item }}</flux:text>
                                                <div class="shrink-0"><flux:text size="sm">{{ \Illuminate\Support\Carbon::parse($date)->format('j M Y') }}</flux:text></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </flux:tab.panel>
                        </flux:tab.group>
                    </flux:card.body>
                </flux:card>

                <flux:card data-reveal style="--delay:80ms">
                    <flux:card.header>
                        <flux:card.heading size="lg">Quality checks</flux:card.heading>
                        <flux:card.subheading>Automated tests run on every change, by area.</flux:card.subheading>
                    </flux:card.header>
                    <flux:card.body>
                        <div class="flex flex-col items-center gap-6">
                            <div class="relative size-44">
                                <flux:chart :value="$tests" class="size-full">
                                    <flux:chart.svg gutter="0">
                                        <flux:chart.pie field="total" label-field="label" inner-radius="66%" />
                                    </flux:chart.svg>
                                    <flux:chart.tooltip>
                                        <flux:chart.tooltip.heading field="label" />
                                        <flux:chart.tooltip.value field="total" label="Tests">
                                            <flux:chart.tooltip.indicator />
                                        </flux:chart.tooltip.value>
                                    </flux:chart.tooltip>
                                </flux:chart>
                                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                                    <flux:heading size="xl">{{ $testTotal }}</flux:heading>
                                    <flux:text size="sm">passing</flux:text>
                                </div>
                            </div>

                            <div class="flex w-full flex-col gap-2">
                                @foreach ($tests as $row)
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex min-w-0 items-center gap-2">
                                            <div class="size-2.5 shrink-0 rounded-full {{ $row['dot'] }}"></div>
                                            <flux:text>{{ $row['label'] }}</flux:text>
                                        </div>
                                        <flux:text variant="strong">{{ $row['total'] }}</flux:text>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </flux:card.body>
                </flux:card>
            </section>

            {{-- ============ MODULE DETAILS ============ --}}
            <section id="modules" class="flex scroll-mt-24 flex-col gap-4 pt-6">
                <div data-reveal class="flex flex-col gap-1">
                    <flux:heading size="xl" level="2">Module details</flux:heading>
                    <flux:text>What has been delivered in each module, and what comes next.</flux:text>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($modules as $i => $m)
                        @php($status = $statuses[$m['status']])
                        <flux:card size="sm" data-reveal style="--delay:{{ ($i % 3) * 60 }}ms">
                            <div class="flex h-full flex-col gap-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <div class="grid size-10 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-brand-300 to-brand-600 text-neutral-950 shadow-lg shadow-brand-600/20">
                                            <flux:icon :icon="$m['icon']" variant="mini" />
                                        </div>
                                        <div class="min-w-0">
                                            <flux:text size="sm">Module {{ $i + 1 }}</flux:text>
                                            <flux:heading size="lg">{{ $m['name'] }}</flux:heading>
                                        </div>
                                    </div>
                                    <flux:badge size="sm" :color="$status['color']">{{ $status['label'] }}</flux:badge>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="flex-1"><flux:progress :value="$m['progress']" /></div>
                                    <flux:text variant="strong">{{ $m['progress'] }}%</flux:text>
                                </div>

                                <flux:text>{{ $m['summary'] }}</flux:text>

                                @if ($m['done'])
                                    <ul class="flex flex-col gap-2">
                                        @foreach ($m['done'] as $item)
                                            <li class="flex gap-2.5">
                                                <flux:icon.check-circle variant="mini" class="mt-px shrink-0 text-brand-600 dark:text-brand-400" />
                                                <flux:text>{{ $item }}</flux:text>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <div class="flex gap-2.5">
                                        <flux:icon.clock variant="mini" class="mt-px shrink-0 text-neutral-400" />
                                        <flux:text>Not started yet.</flux:text>
                                    </div>
                                @endif

                                <div class="mt-auto flex items-start gap-2.5 border-t border-neutral-200/70 pt-4 dark:border-white/10">
                                    <flux:icon.arrow-right-circle variant="mini" class="mt-px shrink-0 text-neutral-400" />
                                    <flux:text><strong>Next:</strong> {{ $m['next'] }}</flux:text>
                                </div>
                            </div>
                        </flux:card>
                    @endforeach
                </div>
            </section>

            {{-- ============ RECENT UPDATES + FOUNDATION ============ --}}
            <section class="grid grid-cols-1 gap-6 pt-6 lg:grid-cols-3">
                <flux:card data-reveal class="lg:col-span-2">
                    <flux:card.header>
                        <flux:card.heading size="lg">Recent updates</flux:card.heading>
                        <flux:card.subheading>What changed, day by day.</flux:card.subheading>
                    </flux:card.header>
                    <flux:card.body>
                        <flux:timeline align="start">
                            @foreach ($updates as [$date, $items])
                                <flux:timeline.item status="complete">
                                    <flux:timeline.indicator>
                                        <flux:icon.sparkles variant="micro" />
                                    </flux:timeline.indicator>
                                    <flux:timeline.content>
                                        <div class="flex flex-col gap-3 pb-8">
                                            <flux:heading>{{ \Illuminate\Support\Carbon::parse($date)->format('l, j M Y') }}</flux:heading>
                                            <ul class="flex flex-col gap-2">
                                                @foreach ($items as $item)
                                                    <li class="flex gap-2.5">
                                                        <flux:icon.plus-circle variant="mini" class="mt-px shrink-0 text-brand-600 dark:text-brand-400" />
                                                        <flux:text>{{ $item }}</flux:text>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </flux:timeline.content>
                                </flux:timeline.item>
                            @endforeach
                        </flux:timeline>
                    </flux:card.body>
                </flux:card>

                <flux:card data-reveal style="--delay:80ms">
                    <flux:card.header>
                        <flux:card.heading size="lg">Platform foundation</flux:card.heading>
                        <flux:card.subheading>Built once and shared by every module.</flux:card.subheading>
                    </flux:card.header>
                    <flux:card.body>
                        <div class="flex flex-col gap-3">
                            @foreach ($foundation as [$icon, $text])
                                <div class="flex items-center gap-3 rounded-lg border border-neutral-200/80 p-3 dark:border-white/10">
                                    <div class="grid size-8 shrink-0 place-items-center rounded-md bg-brand-500/12 text-brand-700 dark:text-brand-400">
                                        <flux:icon :icon="$icon" variant="mini" />
                                    </div>
                                    <flux:text>{{ $text }}</flux:text>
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
                        <flux:button href="mailto:{{ $site['email'] }}?subject={{ rawurlencode('SKIM 2.0 progress') }}" size="sm" icon="envelope">E-mail</flux:button>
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
