@php
    $themes = [
        'php' => [
            'gradient' => 'from-indigo-500 via-violet-500 to-fuchsia-500',
            'tile' => 'from-indigo-500 to-violet-600',
            'glowA' => 'bg-indigo-500/40',
            'glowB' => 'bg-fuchsia-500/30',
            'ring' => 'border-indigo-400/20',
            'dot' => 'bg-indigo-300',
            'accent' => 'text-indigo-600 dark:text-indigo-400',
            'soft' => 'bg-indigo-500/10 text-indigo-700 ring-indigo-500/20 dark:text-indigo-300',
            'check' => 'text-indigo-500',
            'button' => 'from-indigo-600 to-violet-600 shadow-indigo-500/30 hover:shadow-indigo-500/50',
            'border' => '#6366f1',
            'border2' => '#d946ef',
            'command' => 'text-violet-300',
        ],
        'rust' => [
            'gradient' => 'from-orange-500 via-amber-500 to-red-500',
            'tile' => 'from-orange-500 to-red-600',
            'glowA' => 'bg-orange-500/40',
            'glowB' => 'bg-red-500/30',
            'ring' => 'border-orange-400/20',
            'dot' => 'bg-orange-300',
            'accent' => 'text-orange-600 dark:text-orange-400',
            'soft' => 'bg-orange-500/10 text-orange-700 ring-orange-500/20 dark:text-orange-300',
            'check' => 'text-orange-500',
            'button' => 'from-orange-500 to-red-600 shadow-orange-500/30 hover:shadow-orange-500/50',
            'border' => '#f97316',
            'border2' => '#ef4444',
            'command' => 'text-orange-300',
        ],
        'go' => [
            'gradient' => 'from-cyan-400 via-sky-500 to-blue-600',
            'tile' => 'from-cyan-400 to-blue-600',
            'glowA' => 'bg-cyan-500/40',
            'glowB' => 'bg-blue-500/30',
            'ring' => 'border-cyan-400/20',
            'dot' => 'bg-cyan-300',
            'accent' => 'text-cyan-600 dark:text-cyan-400',
            'soft' => 'bg-cyan-500/10 text-cyan-700 ring-cyan-500/20 dark:text-cyan-300',
            'check' => 'text-cyan-500',
            'button' => 'from-cyan-500 to-blue-600 shadow-cyan-500/30 hover:shadow-cyan-500/50',
            'border' => '#06b6d4',
            'border2' => '#3b82f6',
            'command' => 'text-cyan-300',
        ],
    ];
@endphp

<div class="relative">
    {{-- ================= 1. Intro ================= --}}
    <section class="lz-noise relative isolate flex min-h-screen items-center overflow-hidden py-16">
        <div class="absolute inset-0 -z-10">
            <div class="lz-grid absolute inset-0"></div>
            <div class="lz-blob absolute -top-32 left-[15%] size-[34rem] rounded-full bg-primary-400/25 blur-[130px]"></div>
            <div class="lz-blob absolute top-[10%] right-[10%] size-[30rem] rounded-full bg-secondary-400/30 blur-[130px]" style="animation-delay: -6s"></div>
            <div class="lz-blob absolute bottom-0 left-1/3 size-[28rem] rounded-full bg-indigo-400/15 blur-[130px]" style="animation-delay: -12s"></div>
        </div>

        <div class="mx-auto w-full max-w-6xl px-6 text-center lg:px-8">
            <div class="lz-reveal relative mx-auto grid size-24 place-items-center">
                <span class="lz-ping-soft absolute inset-2 rounded-3xl bg-gradient-to-br from-secondary-400/50 to-primary-400/50"></span>
                <span class="absolute -inset-4 rounded-full bg-gradient-to-br from-secondary-400/40 to-primary-500/40 blur-2xl"></span>
                <div class="lz-float relative grid size-24 place-items-center rounded-3xl bg-white/80 shadow-2xl ring-1 ring-gray-900/5 backdrop-blur dark:bg-gray-900/80 dark:ring-white/10">
                    <img src="{{ asset('images/zeus-logo.png') }}" alt="LaraZeus" class="size-14">
                </div>
            </div>

            <div class="lz-reveal mt-6 inline-flex items-center gap-2 rounded-full bg-white/70 px-4 py-1.5 text-sm font-semibold text-gray-700 ring-1 ring-gray-900/10 backdrop-blur dark:bg-white/5 dark:text-gray-200 dark:ring-white/10" style="--d: 80ms">
                @svg('tabler-sparkles', 'size-4 text-secondary-500')
                LaraZeus Ecosystem
                <span class="text-gray-300 dark:text-gray-600">·</span>
                <a href="https://larazeus.com" target="_blank" rel="noreferrer" class="text-primary-600 hover:underline dark:text-primary-400">larazeus.com</a>
            </div>

            <h1 class="lz-reveal title-font mt-5 text-6xl font-extrabold tracking-tight sm:text-7xl" style="--d: 140ms">
                <span class="lz-gradient-text">LaraZeus</span>
            </h1>

            <p class="lz-reveal title-font mx-auto mt-4 max-w-3xl text-2xl font-bold leading-snug text-gray-900 dark:text-white sm:text-3xl" style="--d: 200ms">
                Elevate your projects fast, with practical open-source &amp; premium packages
            </p>

            <div class="lz-reveal mx-auto mt-6 max-w-3xl space-y-4 text-lg leading-relaxed text-gray-600 dark:text-gray-300" style="--d: 260ms">
                <p>
                    LaraZeus builds production-ready open-source and premium plugins, kits, and UI components that help developers ship better applications faster. From dynamic form builders and full-featured CMS tools to help desk ticketing and appointment booking, our ecosystem is designed to be customizable, RTL-ready, and easy to configure.
                </p>
                <p class="text-base text-gray-500 dark:text-gray-400">
                    Today, our packages power Laravel and FilamentPHP applications across the TALL stack. As we grow beyond PHP, we are actively planning to bring the same developer-first philosophy to the Go and Rust ecosystems.
                </p>
            </div>

            {{-- Ecosystem jump cards --}}
            <div class="mt-10 grid gap-5 sm:grid-cols-3">
                @foreach ($ecosystems as $index => $item)
                    @php
                        $ecosystem = $item['ecosystem'];
                        $theme = $themes[$ecosystem->value];
                    @endphp
                    <a
                        href="#{{ $ecosystem->value }}"
                        class="lz-reveal lz-border-glow group relative overflow-hidden rounded-3xl bg-white/80 p-6 text-start shadow-xl shadow-gray-900/5 backdrop-blur transition duration-500 hover:-translate-y-2 hover:shadow-2xl dark:bg-gray-900/80"
                        style="--d: {{ 320 + $index * 100 }}ms; --lz-glow: {{ $theme['border'] }}; --lz-glow-2: {{ $theme['border2'] }}"
                    >
                        <div class="pointer-events-none absolute -bottom-10 -right-10 opacity-[0.07] transition duration-700 group-hover:rotate-12 group-hover:scale-125 group-hover:opacity-[0.12]">
                            @svg($ecosystem->getIcon(), 'size-44')
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="grid size-14 place-items-center rounded-2xl bg-gradient-to-br {{ $theme['tile'] }} text-white shadow-lg transition duration-500 group-hover:-rotate-6 group-hover:scale-110">
                                @svg($ecosystem->getIcon(), 'size-8')
                            </span>
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider {{ $item['available'] ? 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' : 'bg-gray-900/5 text-gray-500 dark:bg-white/10 dark:text-gray-400' }}">
                                <span class="size-1.5 rounded-full {{ $item['available'] ? 'animate-pulse bg-emerald-500' : 'bg-gray-400' }}"></span>
                                {{ $item['status'] }}
                            </span>
                        </div>
                        <div class="title-font mt-6 text-2xl font-extrabold tracking-tight text-gray-950 dark:text-white">{{ $ecosystem->fullLabel() }}</div>
                        <div class="mt-1 flex items-center justify-between text-sm font-medium text-gray-500 dark:text-gray-400">
                            {{ $ecosystem->registryName() }}
                            @svg('tabler-arrow-down', 'size-5 transition duration-300 group-hover:translate-y-1 ' . $theme['accent'])
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= 2–4. Ecosystems ================= --}}
    @foreach ($ecosystems as $index => $item)
        @php
            $ecosystem = $item['ecosystem'];
            $theme = $themes[$ecosystem->value];
            $isReversed = $index % 2 === 1;
        @endphp

        <section id="{{ $ecosystem->value }}" class="relative scroll-mt-0 overflow-hidden py-24 sm:py-32 {{ $isReversed ? 'bg-gray-50 dark:bg-gray-900/40' : '' }}">
            <div class="mx-auto grid max-w-7xl items-center gap-14 px-6 lg:grid-cols-2 lg:gap-20 lg:px-8">
                {{-- Visual panel --}}
                <div class="lz-reveal {{ $isReversed ? 'lg:order-2' : '' }}">
                    <div class="lz-noise group relative isolate aspect-[4/5] overflow-hidden rounded-[2.5rem] bg-gray-950 shadow-2xl ring-1 ring-white/10 sm:aspect-square">
                        <div class="lz-grid absolute inset-0 opacity-60 [mask-image:radial-gradient(ellipse_at_center,#000_30%,transparent_75%)]"></div>
                        <div class="lz-blob absolute -left-20 -top-20 size-96 rounded-full {{ $theme['glowA'] }} blur-[100px]"></div>
                        <div class="lz-blob absolute -bottom-24 -right-16 size-96 rounded-full {{ $theme['glowB'] }} blur-[100px]" style="animation-delay: -8s"></div>

                        {{-- Rings & orbit --}}
                        <div class="absolute inset-0 grid place-items-center">
                            <div class="relative size-[78%]">
                                <div class="absolute inset-0 rounded-full border border-dashed {{ $theme['ring'] }}"></div>
                                <div class="absolute inset-[16%] rounded-full border {{ $theme['ring'] }}"></div>
                                <div class="absolute inset-[32%] rounded-full border border-dashed {{ $theme['ring'] }}"></div>

                                <div class="lz-orbit absolute inset-0" style="animation-duration: 24s">
                                    <span class="absolute left-1/2 top-0 size-3 -translate-x-1/2 -translate-y-1/2 rounded-full {{ $theme['dot'] }} shadow-[0_0_20px_4px_rgba(255,255,255,.45)]"></span>
                                </div>
                                <div class="lz-orbit-reverse absolute inset-[16%]" style="animation-duration: 18s">
                                    <span class="absolute bottom-0 left-1/2 size-2.5 -translate-x-1/2 translate-y-1/2 rounded-full bg-white/80"></span>
                                </div>

                                {{-- Giant icon --}}
                                <div class="absolute inset-[34%] grid place-items-center">
                                    <span class="absolute inset-0 rounded-[2rem] bg-gradient-to-br {{ $theme['tile'] }} opacity-60 blur-2xl transition duration-700 group-hover:opacity-90"></span>
                                    @if ($item['available'])
                                        <span class="lz-ping-soft absolute inset-0 rounded-[2rem] bg-gradient-to-br {{ $theme['tile'] }}"></span>
                                    @endif
                                    <div class="lz-float relative grid size-full place-items-center rounded-[2rem] bg-gradient-to-br {{ $theme['tile'] }} text-white shadow-2xl ring-1 ring-white/20">
                                        @svg($ecosystem->getIcon(), 'size-3/5 transition duration-700 group-hover:scale-110')
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Floating status --}}
                        <div class="absolute left-6 top-6 flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-wider text-white ring-1 ring-white/15 backdrop-blur-md">
                            @if ($item['available'])
                                <span class="relative flex size-2">
                                    <span class="absolute inline-flex size-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                                    <span class="relative inline-flex size-2 rounded-full bg-emerald-400"></span>
                                </span>
                            @else
                                @svg('tabler-clock', 'size-3.5 text-white/70')
                            @endif
                            {{ $item['status'] }}
                        </div>

                        <div class="absolute right-6 top-6 rounded-full bg-white/10 px-4 py-2 text-xs font-semibold text-white/80 ring-1 ring-white/15 backdrop-blur-md">
                            {{ $ecosystem->registryName() }}
                        </div>

                        {{-- Terminal --}}
                        <div class="absolute inset-x-6 bottom-6" dir="ltr">
                            <div class="overflow-hidden rounded-2xl bg-black/50 ring-1 ring-white/10 backdrop-blur-xl">
                                <div class="font-mono-code flex items-center justify-between gap-3 px-5 py-4 text-sm">
                                    <div class="truncate text-gray-200">
                                        <span class="text-gray-500">❯</span>
                                        <span class="{{ $theme['command'] }}">{{ str($item['install'])->before(' ') }}</span>
                                        {{ str($item['install'])->after(' ') }}
                                    </div>
                                    @if ($item['available'])
                                        <span class="shrink-0 rounded-md bg-emerald-500/20 px-2 py-0.5 text-xs font-semibold text-emerald-300">ready</span>
                                    @else
                                        <span class="inline-flex shrink-0 items-center gap-1 rounded-md bg-white/10 px-2 py-0.5 text-xs font-semibold text-gray-300">@svg('tabler-lock', 'size-3') soon</span>
                                    @endif
                                </div>
                                <div class="relative h-px overflow-hidden bg-white/5">
                                    <div class="lz-beam absolute inset-y-0 w-1/4 bg-gradient-to-r from-transparent via-white/70 to-transparent"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Content --}}
                <div class="{{ $isReversed ? 'lg:order-1' : '' }}">
                    <div class="lz-reveal flex items-center gap-4">
                        <span class="title-font bg-gradient-to-br {{ $theme['gradient'] }} bg-clip-text text-6xl font-extrabold leading-none text-transparent">0{{ $index + 1 }}</span>
                        <span class="h-px flex-1 bg-gradient-to-r from-gray-900/15 to-transparent dark:from-white/15 rtl:bg-gradient-to-l"></span>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $theme['soft'] }}">
                            @svg($ecosystem->getIcon(), 'size-4')
                            {{ $ecosystem->registryName() }}
                        </span>
                    </div>

                    <h2 class="lz-reveal title-font mt-8 text-5xl font-extrabold tracking-tight sm:text-7xl" style="--d: 80ms">
                        <span class="bg-gradient-to-r {{ $theme['gradient'] }} bg-clip-text text-transparent">{{ $ecosystem->fullLabel() }}</span>
                    </h2>

                    <p class="lz-reveal title-font mt-5 text-2xl font-bold leading-snug text-gray-900 dark:text-white" style="--d: 140ms">
                        {{ $item['subheading'] }}
                    </p>

                    <div class="lz-reveal mt-6 space-y-4 text-lg leading-relaxed text-gray-600 dark:text-gray-300" style="--d: 200ms">
                        @foreach ($item['paragraphs'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <ul class="lz-reveal mt-8 flex flex-wrap gap-2.5" style="--d: 260ms">
                        @foreach ($item['highlights'] as $highlight)
                            <li class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-gray-900/5 dark:bg-gray-900 dark:text-gray-200 dark:ring-white/10">
                                @svg('tabler-circle-check-filled', 'size-4 ' . $theme['check'])
                                {{ $highlight }}
                            </li>
                        @endforeach
                    </ul>

                    <div class="lz-reveal mt-10 flex flex-wrap items-center gap-4" style="--d: 320ms">
                        @if ($item['available'])
                            <a href="{{ url('/admin') }}" class="lz-shine group inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r {{ $theme['button'] }} px-7 py-4 font-bold text-white shadow-xl transition hover:-translate-y-0.5">
                                @svg('tabler-player-play-filled', 'size-5')
                                Explore the live demos
                                @svg('tabler-arrow-right', 'size-5 transition group-hover:translate-x-1 rtl:rotate-180 rtl:group-hover:-translate-x-1')
                            </a>
                            <a href="https://packagist.org/packages/lara-zeus/" target="_blank" rel="noreferrer" class="inline-flex items-center gap-2 rounded-2xl px-6 py-4 font-semibold text-gray-900 ring-1 ring-gray-900/10 transition hover:bg-gray-900/5 dark:text-white dark:ring-white/15 dark:hover:bg-white/5">
                                @svg('tabler-package', 'size-5')
                                Browse on Packagist
                            </a>
                        @else
                            <a href="https://github.com/lara-zeus" target="_blank" rel="noreferrer" class="lz-shine group inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r {{ $theme['button'] }} px-7 py-4 font-bold text-white shadow-xl transition hover:-translate-y-0.5">
                                @svg('tabler-bell-ringing', 'size-5')
                                Follow progress on GitHub
                                @svg('tabler-arrow-up-right', 'size-5 transition group-hover:translate-x-0.5 group-hover:-translate-y-0.5')
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endforeach
</div>
