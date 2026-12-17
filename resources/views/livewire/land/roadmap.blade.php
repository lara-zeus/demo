@php
    $milestones = [
        ['label' => 'Now', 'title' => 'PHP · Laravel · Filament', 'description' => 'Business kits, plugins, and TALL stack components on Packagist.', 'icon' => 'tabler-brand-php', 'tile' => 'from-indigo-500 to-violet-600 shadow-indigo-500/40', 'state' => 'live'],
        ['label' => 'Next', 'title' => 'Rust crates', 'description' => 'Type-safe building blocks and developer utilities on Crates.io.', 'icon' => 'tabler-brand-rust', 'tile' => 'from-orange-500 to-amber-600 shadow-orange-500/40', 'state' => 'planned'],
        ['label' => 'Then', 'title' => 'Go modules', 'description' => 'Idiomatic, minimal-dependency modules on pkg.go.dev.', 'icon' => 'tabler-brand-golang', 'tile' => 'from-cyan-400 to-sky-600 shadow-cyan-500/40', 'state' => 'planned'],
    ];
@endphp

<section id="roadmap" class="relative scroll-mt-24 overflow-hidden bg-gray-50 py-24 dark:bg-gray-900/40 sm:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <div class="lz-reveal inline-flex items-center gap-2 rounded-full bg-amber-500/10 px-4 py-1.5 text-sm font-semibold text-amber-700 ring-1 ring-inset ring-amber-500/20 dark:text-amber-300">
                @svg('tabler-route', 'size-4')
                Multi-language roadmap
            </div>
            <h2 class="lz-reveal title-font mt-6 text-4xl font-extrabold tracking-tight text-gray-950 dark:text-white sm:text-6xl" style="--d: 80ms">
                The road ahead is <span class="lz-gradient-text">electric.</span>
            </h2>
        </div>

        <div class="relative mt-20">
            {{-- Connector line --}}
            <div class="absolute left-[16.66%] right-[16.66%] top-10 hidden h-0.5 overflow-hidden rounded-full bg-gray-900/10 dark:bg-white/10 lg:block">
                <div class="h-full w-1/3 bg-gradient-to-r from-indigo-500 to-orange-500 rtl:ms-auto rtl:bg-gradient-to-l"></div>
                <div class="lz-beam absolute inset-y-0 w-1/5 bg-gradient-to-r from-transparent via-white to-transparent dark:via-primary-300"></div>
            </div>

            <ol class="grid gap-12 lg:grid-cols-3 lg:gap-8">
                @foreach ($milestones as $index => $milestone)
                    <li class="lz-reveal relative flex flex-col items-center text-center" style="--d: {{ $index * 150 }}ms">
                        <div class="relative">
                            @if ($milestone['state'] === 'live')
                                <span class="lz-ping-soft absolute inset-0 rounded-3xl bg-indigo-500/40"></span>
                            @endif
                            <div class="relative grid size-20 place-items-center rounded-3xl bg-gradient-to-br {{ $milestone['tile'] }} text-white shadow-2xl ring-8 ring-gray-50 dark:ring-gray-950 {{ $milestone['state'] === 'planned' ? 'opacity-90 saturate-[.8]' : '' }}">
                                @svg($milestone['icon'], 'size-11')
                            </div>
                        </div>

                        <span class="mt-6 inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wider {{ $milestone['state'] === 'live' ? 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' : 'bg-gray-900/5 text-gray-600 dark:bg-white/10 dark:text-gray-300' }}">
                            @if ($milestone['state'] === 'live')
                                @svg('tabler-circle-check-filled', 'size-3.5')
                            @else
                                @svg('tabler-clock', 'size-3.5')
                            @endif
                            {{ $milestone['label'] }}
                        </span>
                        <h3 class="title-font mt-4 text-2xl font-extrabold tracking-tight text-gray-950 dark:text-white">{{ $milestone['title'] }}</h3>
                        <p class="mt-2 max-w-xs leading-relaxed text-gray-600 dark:text-gray-400">{{ $milestone['description'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>
