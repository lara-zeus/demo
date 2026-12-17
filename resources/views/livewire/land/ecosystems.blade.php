@php
    $ecosystemStyles = [
        'php' => [
            'tile' => 'from-indigo-500 via-violet-500 to-purple-600 shadow-indigo-500/40',
            'text' => 'from-indigo-500 to-violet-500',
            'badge' => 'bg-indigo-500/10 text-indigo-700 ring-indigo-500/20 dark:text-indigo-300',
            'dot' => 'bg-emerald-500',
            'spot' => 'rgb(99 102 241 / .14)',
            'glow' => 'bg-indigo-500/20',
            'watermark' => 'text-indigo-500/[0.06] dark:text-indigo-400/[0.07]',
            'chip' => 'hover:ring-indigo-500/40 hover:text-indigo-600 dark:hover:text-indigo-300',
        ],
        'rust' => [
            'tile' => 'from-orange-500 via-amber-500 to-red-500 shadow-orange-500/40',
            'text' => 'from-orange-500 to-amber-500',
            'badge' => 'bg-orange-500/10 text-orange-700 ring-orange-500/20 dark:text-orange-300',
            'dot' => 'bg-amber-500',
            'spot' => 'rgb(249 115 22 / .14)',
            'glow' => 'bg-orange-500/20',
            'watermark' => 'text-orange-500/[0.07] dark:text-orange-400/[0.08]',
            'chip' => '',
        ],
        'go' => [
            'tile' => 'from-cyan-400 via-sky-500 to-blue-600 shadow-cyan-500/40',
            'text' => 'from-cyan-500 to-sky-500',
            'badge' => 'bg-cyan-500/10 text-cyan-700 ring-cyan-500/20 dark:text-cyan-300',
            'dot' => 'bg-cyan-500',
            'spot' => 'rgb(6 182 212 / .14)',
            'glow' => 'bg-cyan-500/20',
            'watermark' => 'text-cyan-500/[0.07] dark:text-cyan-400/[0.08]',
            'chip' => '',
        ],
    ];

    $php = collect($ecosystems)->first(fn (array $item): bool => $item['available']);
    $planned = collect($ecosystems)->reject(fn (array $item): bool => $item['available'])->values();
    $phpStyle = $ecosystemStyles[$php['ecosystem']->value];
    $allPhpPackages = collect($flagshipPackages)->map(fn (array $p): array => ['name' => $p['name'], 'icon' => $p['icon'], 'slug' => $p['slug']])
        ->merge(collect($developerTools)->map(fn (array $t): array => ['name' => $t['name'], 'icon' => $t['icon'], 'slug' => $t['slug']]));
@endphp

<section id="ecosystems" class="relative scroll-mt-24 py-24 sm:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        {{-- Heading --}}
        <div class="mx-auto max-w-3xl text-center">
            <div class="lz-reveal inline-flex items-center gap-2 rounded-full bg-primary-500/10 px-4 py-1.5 text-sm font-semibold text-primary-700 ring-1 ring-inset ring-primary-500/20 dark:text-primary-300">
                @svg('tabler-world', 'size-4')
                One philosophy. Three ecosystems.
            </div>
            <h2 class="lz-reveal title-font mt-6 text-4xl font-extrabold tracking-tight text-gray-950 dark:text-white sm:text-6xl" style="--d: 80ms">
                Wherever you build,
                <span class="lz-gradient-text">Zeus has your back.</span>
            </h2>
            <p class="lz-reveal mt-6 text-lg leading-relaxed text-gray-600 dark:text-gray-300" style="--d: 160ms">
                Today our packages power Laravel and FilamentPHP applications across the TALL stack. Next, we're bringing the same developer-first philosophy to Rust and Go.
            </p>
        </div>

        {{-- PHP flagship card --}}
        <article
            class="lz-reveal lz-spotlight group relative mt-16 overflow-hidden rounded-[2.5rem] bg-white p-8 shadow-2xl shadow-gray-900/5 ring-1 ring-gray-900/5 dark:bg-gray-900 dark:ring-white/10 sm:p-12 lg:p-14"
            style="--lz-spot: {{ $phpStyle['spot'] }}"
        >
            <div class="pointer-events-none absolute -right-24 -top-24 {{ $phpStyle['watermark'] }}">
                @svg($php['ecosystem']->getIcon(), 'size-[28rem] transition-transform duration-1000 group-hover:rotate-12 group-hover:scale-110')
            </div>
            <div class="pointer-events-none absolute -bottom-32 -left-20 size-96 rounded-full {{ $phpStyle['glow'] }} blur-3xl"></div>

            <div class="relative grid gap-12 lg:grid-cols-2 lg:gap-16">
                <div>
                    <div class="flex flex-wrap items-center gap-3">
                        <div class="grid size-20 place-items-center rounded-3xl bg-gradient-to-br {{ $phpStyle['tile'] }} text-white shadow-2xl transition-transform duration-500 group-hover:-rotate-6 group-hover:scale-105">
                            @svg($php['ecosystem']->getIcon(), 'size-12')
                        </div>
                        <div class="flex flex-col gap-2">
                            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-emerald-700 ring-1 ring-inset ring-emerald-500/20 dark:text-emerald-300">
                                <span class="relative flex size-2">
                                    <span class="absolute inline-flex size-full animate-ping rounded-full bg-emerald-500 opacity-75"></span>
                                    <span class="relative inline-flex size-2 rounded-full bg-emerald-500"></span>
                                </span>
                                {{ $php['status'] }}
                            </span>
                            <span class="inline-flex w-fit items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $phpStyle['badge'] }}">
                                @svg('tabler-package', 'size-3.5')
                                {{ $php['ecosystem']->registryName() }}
                            </span>
                        </div>
                    </div>

                    <h3 class="title-font mt-8 text-4xl font-extrabold tracking-tight text-gray-950 dark:text-white sm:text-5xl">
                        <span class="bg-gradient-to-r {{ $phpStyle['text'] }} bg-clip-text text-transparent">{{ $php['ecosystem']->fullLabel() }}</span>
                    </h3>
                    <p class="mt-3 text-xl font-semibold text-gray-800 dark:text-gray-100">{{ $php['subheading'] }}</p>

                    <div class="mt-6 space-y-4 text-base leading-relaxed text-gray-600 dark:text-gray-300">
                        @foreach ($php['paragraphs'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <ul class="mt-8 flex flex-wrap gap-2">
                        @foreach ($php['highlights'] as $highlight)
                            <li class="inline-flex items-center gap-1.5 rounded-full bg-gray-900/5 px-3 py-1.5 text-sm font-medium text-gray-700 dark:bg-white/5 dark:text-gray-200">
                                @svg('tabler-circle-check-filled', 'size-4 text-emerald-500')
                                {{ $highlight }}
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-10 flex flex-wrap gap-3">
                        <a href="https://packagist.org/packages/lara-zeus/" target="_blank" rel="noreferrer" class="lz-shine group/btn inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-indigo-600 to-violet-600 px-6 py-3.5 font-semibold text-white shadow-lg shadow-indigo-500/30 transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-indigo-500/40">
                            Browse on Packagist
                            @svg('tabler-arrow-up-right', 'size-5 transition group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5')
                        </a>
                        <a href="https://larazeus.com/docs" target="_blank" rel="noreferrer" class="inline-flex items-center gap-2 rounded-2xl px-6 py-3.5 font-semibold text-gray-900 ring-1 ring-gray-900/10 transition hover:bg-gray-900/5 dark:text-white dark:ring-white/15 dark:hover:bg-white/5">
                            @svg('tabler-book', 'size-5')
                            Read the docs
                        </a>
                    </div>
                </div>

                {{-- Package constellation --}}
                <div class="relative">
                    <div class="lz-dots absolute inset-0 rounded-3xl opacity-60 [mask-image:radial-gradient(ellipse_at_center,#000_30%,transparent_75%)]"></div>
                    <div class="relative grid h-full grid-cols-2 content-center gap-3 sm:grid-cols-3">
                        @foreach ($allPhpPackages as $index => $package)
                            <a
                                href="https://larazeus.com/{{ $package['slug'] }}"
                                target="_blank"
                                rel="noreferrer"
                                class="lz-reveal group/chip flex items-center gap-3 rounded-2xl bg-white/80 p-3 text-[13px] leading-tight font-semibold text-gray-700 shadow-sm ring-1 ring-gray-900/5 backdrop-blur transition duration-300 hover:-translate-y-1 hover:shadow-lg dark:bg-gray-800/80 dark:text-gray-200 dark:ring-white/10 {{ $phpStyle['chip'] }}"
                                style="--d: {{ 60 * $index }}ms"
                            >
                                <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-indigo-500/10 to-violet-500/15 text-indigo-600 transition group-hover/chip:from-indigo-500 group-hover/chip:to-violet-600 group-hover/chip:text-white dark:text-indigo-300">
                                    @svg($package['icon'], 'size-5')
                                </span>
                                <span class="min-w-0">{{ $package['name'] }}</span>
                            </a>
                        @endforeach

                        <div class="col-span-full mt-3 overflow-hidden rounded-2xl bg-gray-950 ring-1 ring-white/10" dir="ltr">
                            <div class="font-mono-code flex items-center justify-between gap-3 px-5 py-4 text-sm">
                                <div class="truncate text-gray-200">
                                    <span class="text-primary-400">❯</span>
                                    <span class="text-violet-300">composer</span> require <span class="text-emerald-300">lara-zeus/bolt</span>
                                </div>
                                <span class="shrink-0 rounded-md bg-emerald-500/15 px-2 py-0.5 text-xs font-semibold text-emerald-300">ready</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </article>

        {{-- Planned ecosystems --}}
        <div class="mt-8 grid gap-8 lg:grid-cols-2">
            @foreach ($planned as $index => $item)
                @php
                    $ecosystem = $item['ecosystem'];
                    $style = $ecosystemStyles[$ecosystem->value];
                @endphp

                <article
                    class="lz-reveal lz-spotlight group relative flex flex-col overflow-hidden rounded-[2.5rem] bg-white p-8 shadow-2xl shadow-gray-900/5 ring-1 ring-gray-900/5 dark:bg-gray-900 dark:ring-white/10 sm:p-10"
                    style="--lz-spot: {{ $style['spot'] }}; --d: {{ $index * 120 }}ms"
                >
                    <div class="pointer-events-none absolute -right-16 -top-16 {{ $style['watermark'] }}">
                        @svg($ecosystem->getIcon(), 'size-80 transition-transform duration-1000 group-hover:-rotate-12 group-hover:scale-110')
                    </div>
                    <div class="pointer-events-none absolute -bottom-24 -left-16 size-72 rounded-full {{ $style['glow'] }} blur-3xl"></div>

                    <div class="relative flex flex-wrap items-center justify-between gap-4">
                        <div class="grid size-16 place-items-center rounded-2xl bg-gradient-to-br {{ $style['tile'] }} text-white shadow-xl transition-transform duration-500 group-hover:-rotate-6 group-hover:scale-105">
                            @svg($ecosystem->getIcon(), 'size-10')
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $style['badge'] }}">
                                @svg('tabler-package', 'size-3.5')
                                {{ $ecosystem->registryName() }}
                            </span>
                            <span class="inline-flex items-center gap-2 rounded-full bg-gray-900/5 px-3 py-1 text-xs font-bold uppercase tracking-wider text-gray-600 dark:bg-white/10 dark:text-gray-300">
                                <span class="size-1.5 rounded-full {{ $style['dot'] }}"></span>
                                {{ $item['status'] }}
                            </span>
                        </div>
                    </div>

                    <h3 class="title-font relative mt-8 text-4xl font-extrabold tracking-tight">
                        <span class="bg-gradient-to-r {{ $style['text'] }} bg-clip-text text-transparent">{{ $ecosystem->fullLabel() }}</span>
                    </h3>
                    <p class="relative mt-3 text-lg font-semibold text-gray-800 dark:text-gray-100">{{ $item['subheading'] }}</p>

                    <div class="relative mt-5 space-y-4 text-base leading-relaxed text-gray-600 dark:text-gray-300">
                        @foreach ($item['paragraphs'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <ul class="relative mt-6 flex flex-wrap gap-2">
                        @foreach ($item['highlights'] as $highlight)
                            <li class="rounded-full bg-gray-900/5 px-3 py-1.5 text-sm font-medium text-gray-700 dark:bg-white/5 dark:text-gray-200">{{ $highlight }}</li>
                        @endforeach
                    </ul>

                    <div class="relative mt-auto pt-8">
                        <div class="overflow-hidden rounded-2xl bg-gray-950 ring-1 ring-white/10" dir="ltr">
                            <div class="font-mono-code flex items-center justify-between gap-3 px-5 py-4 text-sm">
                                <div class="truncate text-gray-400">
                                    <span class="text-gray-500">❯</span>
                                    {{ $item['install'] }}
                                </div>
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-md bg-white/10 px-2 py-0.5 text-xs font-semibold text-gray-300">
                                    @svg('tabler-lock', 'size-3')
                                    soon
                                </span>
                            </div>
                            <div class="relative h-px overflow-hidden bg-white/5">
                                <div class="lz-beam absolute inset-y-0 w-1/4 bg-gradient-to-r from-transparent {{ $ecosystem === \App\Enums\Ecosystem::Rust ? 'via-orange-400' : 'via-cyan-400' }} to-transparent" style="animation-delay: {{ $index * 1.2 }}s"></div>
                            </div>
                        </div>

                        <a href="https://github.com/lara-zeus" target="_blank" rel="noreferrer" class="group/btn mt-4 inline-flex items-center gap-2 text-sm font-semibold text-gray-900 dark:text-white">
                            @svg('tabler-bell-ringing', 'size-5')
                            Follow progress on GitHub
                            @svg('tabler-arrow-right', 'size-4 transition group-hover/btn:translate-x-1 rtl:rotate-180 rtl:group-hover/btn:-translate-x-1')
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
