@php
    $site = config('site');
    $card = $site['card'];
    $cardUrl = 'https://'.$site['domain'].'/card';
    $tel = 'tel:'.preg_replace('/[^\d+]/', '', $site['phone']);

    // Pre-built by `php artisan card:qr` and committed, so production needs no QR library.
    // If the file is missing the QR code is simply left out rather than breaking the page.
    $qrFile = public_path('images/card/qr.svg');
    $qr = is_file($qrFile) ? file_get_contents($qrFile) : null;

    // Phone and e-mail sit on the front; everything else is on the back
    $primary = [
        ['label' => 'Mobile', 'value' => $site['phone'], 'href' => $tel, 'icon' => 'device-phone-mobile'],
        ['label' => 'E-mail', 'value' => $site['email'], 'href' => 'mailto:'.$site['email'], 'icon' => 'envelope'],
    ];
    $details = array_values(array_filter([
        ['label' => 'Website', 'value' => $site['domain'], 'href' => url('/'), 'icon' => 'globe-alt'],
        ['label' => 'Location', 'value' => $site['location'], 'href' => 'https://maps.google.com/?q='.urlencode($site['location']), 'icon' => 'map-pin', 'external' => true],
        $card['linkedin'] ? ['label' => 'LinkedIn', 'value' => str($card['linkedin'])->after('linkedin.com/')->rtrim('/'), 'href' => $card['linkedin'], 'icon' => 'link', 'external' => true] : null,
        $card['github'] ? ['label' => 'GitHub', 'value' => str($card['github'])->after('github.com/')->rtrim('/'), 'href' => $card['github'], 'icon' => 'code-bracket', 'external' => true] : null,
    ]));
@endphp

<x-layouts.landing
    :title="$card['name'].' | '.$site['name']"
    :description="$card['name'].', '.$card['title'].' at '.$site['name'].'. '.$site['tagline'].'.'"
    path="/card">

    <main class="relative isolate min-h-svh overflow-hidden"
        x-data="{
                // Card motion, ported from the HoloCard component: an animation loop eases tilt and light,
                // drags spin the card with inertia, and it settles on the nearest face.
                flipped: location.hash === '#back',
                moved: false,
                copied: false,
                flip() {}, hover() {}, leave() {}, down() {}, move() {}, up() {},
                init() {
                    const card = this.$refs.card, shadow = this.$refs.shadow;
                    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
                    const max = reduce ? 0 : 12;
                    const start = this.flipped ? 180 : 0;
                    // Plain object (not reactive): it changes every frame
                    const st = { tx: 0, ty: 0, ttx: 0, tty: 0, ry: start, vry: 0, target: start, drag: false, down: null, lastX: 0, lastT: 0, lx: .5, ly: .35, tlx: .5, tly: .35 };
                    const buzz = (p) => { try { navigator.vibrate?.(p) } catch (e) {} };

                    const loop = () => {
                        if (! card.offsetWidth) return setTimeout(loop, 500); // hidden on phones: idle
                        st.tx += (st.ttx - st.tx) * .12; st.ty += (st.tty - st.ty) * .12;
                        st.lx += (st.tlx - st.lx) * .12; st.ly += (st.tly - st.ly) * .12;
                        if (! st.drag) {
                            st.vry *= .95; st.ry += st.vry;
                            if (Math.abs(st.vry) < 1.2) st.ry += (st.target - st.ry) * (reduce ? 1 : .09);
                            else st.target = Math.round(st.ry / 180) * 180;
                        }
                        const ry = st.ry + st.ty, spin = ((ry % 360) + 360) % 360, sweep = Math.sin(spin * Math.PI / 180);
                        const mx = st.lx * 100 + sweep * 40, my = st.ly * 100;
                        card.style.transform = `rotateX(${st.tx}deg) rotateY(${ry}deg)`;
                        card.style.setProperty('--mx', `${mx}%`);
                        card.style.setProperty('--my', `${my}%`);
                        card.style.setProperty('--hx', `${mx * 1.6}%`);
                        card.style.setProperty('--hy', `${my * 1.2}%`);
                        card.style.setProperty('--ho', (.45 + Math.min(.5, (Math.abs(st.tx) + Math.abs(st.ty)) / 26 + Math.abs(sweep) * .4)).toFixed(3));
                        card.style.setProperty('--ca', `${st.ty * 6 + spin}deg`);
                        card.style.setProperty('--st', `${st.ty * 4 + sweep * 60}%`);
                        card.style.setProperty('--ea', `${135 + st.ty * 3}deg`);
                        shadow.style.transform = `translateX(${-st.ty * 1.4}px) scaleX(${(1 - Math.abs(sweep) * .45).toFixed(3)})`;
                        const back = Math.abs(Math.round(st.target / 180)) % 2 === 1;
                        if (back !== this.flipped) this.flipped = back;
                        requestAnimationFrame(loop);
                    };
                    requestAnimationFrame(loop);

                    this.flip = () => { st.target = Math.round(st.ry / 180) * 180 + 180; st.vry = 0; buzz(10); };

                    // Hover tilt (mouse) and light position
                    this.hover = (e) => {
                        const r = card.getBoundingClientRect();
                        const px = (e.clientX - r.left) / r.width, py = (e.clientY - r.top) / r.height;
                        st.tlx = px; st.tly = py;
                        if (! st.drag && e.pointerType === 'mouse') { st.tty = (px - .5) * 2 * max; st.ttx = -(py - .5) * 2 * max; }
                    };
                    this.leave = () => { if (st.drag) return; st.ttx = st.tty = 0; st.tlx = .5; st.tly = .35; };

                    // Drag to spin. It only starts once the pointer moves sideways, so taps still flip,
                    // links still open and vertical swipes still scroll.
                    this.down = (e) => {
                        if (e.button !== 0) return;
                        st.down = { x: e.clientX, y: e.clientY, id: e.pointerId };
                        this.enableMotion();
                    };
                    this.move = (e) => {
                        const d = st.down;
                        if (! d || e.pointerId !== d.id) return;
                        if (! st.drag) {
                            const dx = e.clientX - d.x, dy = e.clientY - d.y;
                            if (Math.abs(dx) < 6 || Math.abs(dx) < Math.abs(dy)) return;
                            st.drag = true; st.vry = 0; st.lastX = e.clientX; st.lastT = performance.now();
                            card.setPointerCapture(d.id); card.classList.add('is-dragging'); buzz(6);
                        }
                        const now = performance.now(), dx = e.clientX - st.lastX;
                        st.ry += dx * .6;
                        st.vry = dx * .6 / Math.max(1, (now - st.lastT) / 16);
                        st.lastX = e.clientX; st.lastT = now;
                    };
                    this.up = () => {
                        if (st.drag) {
                            st.drag = false; this.moved = true; card.classList.remove('is-dragging');
                            st.target = Math.round((st.ry + st.vry * 8) / 180) * 180;
                        }
                        st.down = null;
                    };

                    // Tablet tilt from the gyroscope. iOS asks permission, so that waits for the first touch.
                    let gyro = false;
                    const touch = matchMedia('(hover: none)').matches;
                    const listen = () => {
                        if (gyro) return;
                        gyro = true;
                        addEventListener('deviceorientation', (e) => {
                            if (e.beta == null || e.gamma == null) return;
                            st.ttx = Math.max(-max, Math.min(max, -(e.beta - 45) * .5));
                            st.tty = Math.max(-max, Math.min(max, e.gamma * .6));
                            st.tlx = .5 + e.gamma / 90; st.tly = .5 + (e.beta - 45) / 90;
                        });
                    };
                    this.enableMotion = async () => {
                        if (gyro || reduce || ! touch || ! window.DeviceOrientationEvent) return;
                        try {
                            if (typeof DeviceOrientationEvent.requestPermission === 'function' && await DeviceOrientationEvent.requestPermission() !== 'granted') return;
                            listen();
                        } catch (e) {}
                    };
                    if (touch && window.DeviceOrientationEvent && typeof DeviceOrientationEvent.requestPermission !== 'function') listen();
                },
                async share() {
                    const data = { title: @js($card['name'].' | '.$site['name']), url: @js($cardUrl) };
                    try { if (navigator.share) return await navigator.share(data) } catch (e) { return }
                    await navigator.clipboard.writeText(data.url); this.copied = true; setTimeout(() => this.copied = false, 2000);
                },
            }">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 hidden sm:block bg-[radial-gradient(ellipse_at_center,color-mix(in_oklab,var(--color-brand-400)_18%,transparent),transparent_60%)]"></div>

        {{-- ================= Tablet and up: the flip card ================= --}}
        <div class="hidden min-h-svh flex-col items-center justify-center px-4 py-10 sm:flex">

        {{-- Landscape card at the standard 90 x 55 mm ratio. Sizes are in cqw (percent of card width) so it scales like a printed card. --}}
        <div class="tk-scene" x-ref="scene" x-on:pointermove="hover($event)" x-on:pointerleave="leave()">
            <div x-ref="shadow" class="tk-shadow" aria-hidden="true"></div>

            <div x-ref="card" class="tk-card" role="group" aria-label="Business card, drag or tap to flip"
                x-on:pointerdown="down($event)" x-on:pointermove="move($event)" x-on:pointerup="up()" x-on:pointercancel="up()"
                x-on:click.capture="if (moved) { $event.preventDefault(); $event.stopPropagation(); moved = false }"
                x-on:click="if (! $event.target.closest('a, button')) flip()">

                {{-- Layout: landscape on tablets and up, portrait (upright card) on phones. See .tk-* rules in app.css. --}}

                {{-- ============ FRONT: who you are and how to reach you ============ --}}
                <section class="tk-face tk-front" :inert="flipped" aria-label="Front">
                    <div class="tk-dither"></div>
                    <div class="tk-layer tk-film"></div><div class="tk-layer tk-lines"></div><div class="tk-layer tk-streak"></div><div class="tk-layer tk-glare"></div>

                    <div class="tk-head">
                        <span class="tk-logo tk-foil-fill" style="-webkit-mask: url('/images/brand/mark.png') center / contain no-repeat; mask: url('/images/brand/mark.png') center / contain no-repeat;" role="img" aria-label="{{ $site['name'] }} logo"></span>
                        <span class="tk-xs font-semibold uppercase tracking-[.2em] text-white/90">{{ $site['name'] }}</span>
                    </div>

                    <div class="tk-body">
                        <div class="tk-person">
                            {{-- Headshot: public/images/card/photo.jpg (400x400, metadata stripped) --}}
                            @if (file_exists(public_path('images/card/photo.jpg')))
                                <div class="tk-photo tk-foil-fill shrink-0 rounded-full p-[2px]">
                                    <img src="/images/card/photo.jpg?v={{ filemtime(public_path('images/card/photo.jpg')) }}" alt="{{ $card['name'] }}"
                                        width="400" height="400" draggable="false" class="size-full rounded-full border-2 border-[#0d0d0d] object-cover">
                                </div>
                            @endif
                            <div class="min-w-0">
                                <h1 @class(['tk-name tk-foil font-display leading-[1.05]', 'tk-name--long' => mb_strlen($card['name']) > 14])>{{ $card['name'] }}</h1>
                                <p class="tk-sm tk-title text-white/80">{{ $card['title'] }}</p>
                            </div>
                        </div>

                        <ul class="tk-quick">
                            @foreach ($primary as $d)
                                <li class="min-w-0">
                                    <a href="{{ $d['href'] }}" class="tk-xs group flex min-w-0 items-center gap-1.5 text-white/85 transition hover:text-brand-300">
                                        <flux:icon :name="$d['icon']" variant="micro" class="tk-quick-ico shrink-0 text-brand-300" />
                                        <span class="truncate"><span class="sr-only">{{ $d['label'] }}: </span>{{ $d['value'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>

                        @if ($qr)
                        <div class="tk-qrbox">
                            <div class="tk-qr bg-white [&_svg]:size-full" role="img" aria-label="QR code linking to this card">{!! $qr !!}</div>
                            <span class="tk-label !tracking-[.18em]">Scan</span>
                        </div>
                        @endif
                    </div>
                    <div class="tk-layer tk-edge"></div>
                </section>

                {{-- ============ BACK: the company, plus the remaining links ============ --}}
                <section class="tk-face tk-back" :inert="! flipped" aria-label="Back">
                    <div class="tk-dither tk-dither--back"></div>
                    <div class="tk-layer tk-film"></div><div class="tk-layer tk-lines"></div><div class="tk-layer tk-streak"></div><div class="tk-layer tk-glare"></div>

                    <div class="tk-back-list">
                        <p class="tk-label">More ways to connect</p>
                        <ul class="tk-links">
                            @foreach ($details as $d)
                                <li>
                                    <a href="{{ $d['href'] }}" @if ($d['external'] ?? false) target="_blank" rel="noopener" @endif class="group flex items-center">
                                        <span class="tk-ico grid shrink-0 place-items-center rounded-full text-brand-300 ring-1 ring-brand-400/30">
                                            <flux:icon :name="$d['icon']" variant="micro" class="tk-ico-svg" />
                                        </span>
                                        <span class="tk-sm block min-w-0 truncate text-white/90 transition group-hover:text-brand-300">
                                            <span class="sr-only">{{ $d['label'] }}: </span>{{ $d['value'] }}
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="tk-back-brand">
                        <span class="tk-mark tk-foil-fill" style="-webkit-mask: url('/images/brand/mark.png') center / contain no-repeat; mask: url('/images/brand/mark.png') center / contain no-repeat;" aria-hidden="true"></span>
                        <p class="tk-xs tk-brand-name font-semibold uppercase tracking-[.2em] text-white/90">{{ $site['name'] }}</p>
                        <p class="tk-label tk-tagline !normal-case !tracking-normal">{{ $site['tagline'] }}</p>
                        <p class="tk-label tk-ssm !tracking-[.1em]">SSM {{ str($site['ssm'])->before(' ') }}</p>
                    </div>
                    <div class="tk-layer tk-edge"></div>
                </section>
            </div>
        </div>

        {{-- Actions sit below the card, like a wallet app, so the card itself stays clean --}}
        <div class="mt-8 flex flex-wrap items-center justify-center gap-2.5 text-sm">
            <a href="{{ route('card.vcard') }}" class="shimmer-btn inline-flex items-center justify-center gap-2 rounded-full px-5 py-2.5 font-semibold text-ink">
                <flux:icon.user-plus variant="micro" /> Save contact
            </a>
            <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 rounded-full border border-neutral-300 px-4 py-2.5 font-medium transition hover:border-brand-500/60 hover:text-brand-700 dark:border-white/15 dark:hover:text-brand-300">
                <flux:icon.chat-bubble-left-right variant="micro" /> WhatsApp
            </a>
            <button type="button" x-on:click="share()" class="inline-flex items-center justify-center gap-2 rounded-full border border-neutral-300 px-4 py-2.5 font-medium transition hover:border-brand-500/60 hover:text-brand-700 dark:border-white/15 dark:hover:text-brand-300">
                <flux:icon.share variant="micro" /> <span x-text="copied ? 'Link copied' : 'Share'">Share</span>
            </button>
            <button type="button" x-on:click="flip()" class="inline-flex items-center justify-center gap-2 rounded-full border border-neutral-300 px-4 py-2.5 font-medium transition hover:border-brand-500/60 hover:text-brand-700 dark:border-white/15 dark:hover:text-brand-300">
                <flux:icon.arrow-path variant="micro" /> Flip
            </button>
        </div>
        <p class="mt-4 text-center text-xs text-neutral-500 dark:text-neutral-400">Tap or drag the card to flip it · <a href="{{ url('/') }}" class="underline decoration-brand-500/40 underline-offset-4 hover:decoration-brand-500">{{ $site['domain'] }}</a></p>
        </div>

        {{-- ================= Phone: a scrolling profile page ================= --}}
        <div class="pb-32 sm:hidden">
            {{-- Hero photo with a curved gold edge --}}
            <header class="relative">
                <img src="/images/card/photo-hero.jpg?v={{ @filemtime(public_path('images/card/photo-hero.jpg')) }}" alt="{{ $card['name'] }}"
                    width="900" height="945" class="aspect-[900/945] w-full object-cover object-top">
                <a href="{{ url('/') }}" class="absolute left-4 top-4 inline-flex items-center gap-2 rounded-full bg-ink/80 py-1.5 pl-2 pr-3 text-xs font-semibold uppercase tracking-[.16em] text-white backdrop-blur"
                    style="top: max(1rem, env(safe-area-inset-top));">
                    <span class="block h-4 aspect-[207/256] bg-brand-300" aria-hidden="true"
                        style="-webkit-mask: url('/images/brand/mark.png') center / contain no-repeat; mask: url('/images/brand/mark.png') center / contain no-repeat;"></span>
                    {{ $site['name'] }}
                </a>
                <svg class="absolute inset-x-0 -bottom-px h-16 w-full" viewBox="0 0 100 20" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,0 Q50,30 100,0 L100,20 L0,20 Z" class="fill-white dark:fill-ink" />
                    <path d="M0,0 Q50,30 100,0" fill="none" stroke="var(--color-brand-400)" stroke-width="4" vector-effect="non-scaling-stroke" />
                </svg>
            </header>

            <section class="px-5 text-center">
                <h1 class="font-display text-[2.6rem] leading-tight">{{ $card['name'] }}</h1>
                <p class="mt-1 font-medium text-brand-700 dark:text-brand-300">{{ $card['title'] }}</p>
                <p class="mt-1 text-xs font-semibold uppercase tracking-[.2em] text-neutral-700 dark:text-neutral-300">{{ $site['name'] }}</p>
                <p class="mx-auto mt-3 max-w-xs text-sm text-neutral-500 dark:text-neutral-400">{{ $site['tagline'] }}. Custom systems for organisations that have outgrown spreadsheets.</p>

                <div class="mt-7 grid gap-3">
                    <a href="{{ $tel }}" class="shimmer-btn flex items-center justify-center gap-2 rounded-full py-3.5 font-semibold text-ink">
                        <flux:icon.phone variant="micro" /> Call {{ $site['phone'] }}
                    </a>
                    <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener" class="flex items-center justify-center gap-2 rounded-full border border-brand-500/50 py-3.5 font-semibold text-brand-800 transition active:bg-brand-500/10 dark:text-brand-300">
                        <flux:icon.chat-bubble-left-right variant="micro" /> Message on WhatsApp
                    </a>
                </div>
            </section>

            {{-- Remaining details --}}
            <section class="mx-5 mt-8 overflow-hidden rounded-2xl border border-neutral-200 bg-neutral-50 dark:border-white/10 dark:bg-white/[0.03]">
                <ul class="divide-y divide-neutral-200 dark:divide-white/[0.07]">
                    @foreach (array_merge(array_slice($primary, 1), $details) as $d)
                        <li>
                            <a href="{{ $d['href'] }}" @if ($d['external'] ?? false) target="_blank" rel="noopener" @endif class="flex items-center gap-3.5 px-4 py-3.5 transition active:bg-brand-500/10">
                                <span class="grid size-10 shrink-0 place-items-center rounded-full bg-brand-50 text-brand-700 ring-1 ring-brand-500/20 dark:bg-brand-400/10 dark:text-brand-300">
                                    <flux:icon :name="$d['icon']" variant="mini" class="size-[18px]" />
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-xs text-neutral-500 dark:text-neutral-400">{{ $d['label'] }}</span>
                                    <span class="block break-words text-sm font-medium">{{ $d['value'] }}</span>
                                </span>
                                <flux:icon.chevron-right variant="micro" class="shrink-0 text-neutral-400" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>

            @if ($qr)
            {{-- Share: QR for someone standing next to you, or the share sheet --}}
            <section class="mx-5 mt-4 flex items-center gap-4 rounded-2xl border border-neutral-200 p-4 dark:border-white/10">
                <div class="size-24 shrink-0 rounded-xl bg-white p-2 ring-1 ring-neutral-200 [&_svg]:size-full dark:ring-0" role="img" aria-label="QR code linking to this card">{!! $qr !!}</div>
                <div class="min-w-0">
                    <p class="font-medium">Share my card</p>
                    <p class="mt-0.5 text-xs text-neutral-500 dark:text-neutral-400">Let someone scan this, or send the link.</p>
                    <button type="button" x-on:click="share()" class="mt-2.5 inline-flex items-center gap-1.5 rounded-full border border-neutral-300 px-3 py-1.5 text-xs font-medium dark:border-white/15">
                        <flux:icon.share variant="micro" /> <span x-text="copied ? 'Link copied' : 'Share link'">Share link</span>
                    </button>
                </div>
            </section>
            @endif

            <p class="mt-8 text-center text-xs text-neutral-500 dark:text-neutral-400">
                <a href="{{ url('/') }}" class="underline decoration-brand-500/40 underline-offset-4">{{ $site['domain'] }}</a> · SSM {{ str($site['ssm'])->before(' ') }}
            </p>

            {{-- Floating save button --}}
            {{-- .shimmer-btn sets position: relative, so the fixed positioning lives on a wrapper --}}
            <div class="fixed right-4 z-20" style="bottom: max(1rem, calc(env(safe-area-inset-bottom) + .5rem));">
                <a href="{{ route('card.vcard') }}" class="shimmer-btn inline-flex items-center gap-2 rounded-full py-3 pl-4 pr-5 text-sm font-semibold text-ink">
                    <flux:icon.user-plus variant="mini" class="size-5" /> Save to contacts
                </a>
            </div>
        </div>
    </main>
</x-layouts.landing>
