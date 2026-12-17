@php
    $packageThemes = [
        'bolt' => ['tile' => 'from-amber-400 to-orange-600 shadow-orange-500/30', 'spot' => 'rgb(245 158 11 / .14)', 'span' => 'lg:col-span-4'],
        'translatable-pro' => ['tile' => 'from-indigo-500 to-violet-600 shadow-indigo-500/30', 'spot' => 'rgb(99 102 241 / .14)', 'span' => 'lg:col-span-2'],
        'sky' => ['tile' => 'from-sky-400 to-blue-600 shadow-sky-500/30', 'spot' => 'rgb(14 165 233 / .14)', 'span' => 'lg:col-span-2'],
        'thunder' => ['tile' => 'from-primary-400 to-emerald-600 shadow-primary-500/30', 'spot' => 'rgb(69 179 157 / .16)', 'span' => 'lg:col-span-2'],
        'athena' => ['tile' => 'from-secondary-400 to-rose-600 shadow-rose-500/30', 'spot' => 'rgb(241 148 138 / .18)', 'span' => 'lg:col-span-2'],
    ];
@endphp

<section id="packages" class="relative scroll-mt-24 overflow-hidden bg-gray-50 py-24 dark:bg-gray-900/40 sm:py-32">
    <div class="lz-dots absolute inset-0 opacity-40 [mask-image:linear-gradient(to_bottom,transparent,#000_20%,#000_80%,transparent)]"></div>

    <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-end">
            <div class="max-w-2xl">
                <div class="lz-reveal inline-flex items-center gap-2 rounded-full bg-secondary-500/10 px-4 py-1.5 text-sm font-semibold text-secondary-700 ring-1 ring-inset ring-secondary-500/20 dark:text-secondary-300">
                    @svg('tabler-stack-2', 'size-4')
                    Flagship packages
                </div>
                <h2 class="lz-reveal title-font mt-6 text-4xl font-extrabold tracking-tight text-gray-950 dark:text-white sm:text-6xl" style="--d: 80ms">
                    Whole products,
                    <span class="lz-gradient-text">not just plugins.</span>
                </h2>
                <p class="lz-reveal mt-6 text-lg leading-relaxed text-gray-600 dark:text-gray-300" style="--d: 160ms">
                    Drop complete business apps into your Filament panel — forms, CMS, help desk, bookings, and translations — then tailor every detail.
                </p>
            </div>
            <a href="https://larazeus.com" target="_blank" rel="noreferrer" class="lz-reveal group inline-flex shrink-0 items-center gap-2 rounded-2xl bg-white px-6 py-3.5 font-semibold text-gray-900 shadow-sm ring-1 ring-gray-900/10 transition hover:-translate-y-0.5 hover:shadow-lg dark:bg-gray-900 dark:text-white dark:ring-white/10" style="--d: 200ms">
                See all on larazeus.com
                @svg('tabler-arrow-up-right', 'size-5 transition group-hover:translate-x-0.5 group-hover:-translate-y-0.5')
            </a>
        </div>

        {{-- Bento --}}
        <div class="mt-16 grid gap-6 lg:grid-cols-6">
            @foreach ($flagshipPackages as $index => $package)
                @php $theme = $packageThemes[$package['slug']]; @endphp

                <a
                    href="https://larazeus.com/{{ $package['slug'] }}"
                    target="_blank"
                    rel="noreferrer"
                    class="lz-reveal lz-spotlight group relative flex flex-col overflow-hidden rounded-[2rem] bg-white shadow-xl shadow-gray-900/5 ring-1 ring-gray-900/5 transition duration-500 hover:-translate-y-1.5 hover:shadow-2xl dark:bg-gray-900 dark:ring-white/10 {{ $theme['span'] }} {{ $package['slug'] === 'bolt' ? 'lg:flex-row' : '' }}"
                    style="--lz-spot: {{ $theme['spot'] }}; --d: {{ $index * 80 }}ms"
                >
                    <div class="flex flex-col p-8 {{ $package['slug'] === 'bolt' ? 'lg:w-1/2 lg:p-10' : '' }}">
                        <div class="flex items-center justify-between gap-3">
                            <div class="grid size-14 place-items-center rounded-2xl bg-gradient-to-br {{ $theme['tile'] }} text-white shadow-lg transition-transform duration-500 group-hover:-rotate-6 group-hover:scale-110">
                                @svg($package['icon'], 'size-7')
                            </div>
                            <span class="rounded-full bg-gray-900/5 px-3 py-1 text-xs font-bold text-gray-600 dark:bg-white/10 dark:text-gray-300">{{ $package['tier'] }}</span>
                        </div>
                        <h3 class="title-font mt-6 text-2xl font-extrabold tracking-tight text-gray-950 dark:text-white {{ $package['slug'] === 'bolt' ? 'lg:text-4xl' : '' }}">{{ $package['name'] }}</h3>
                        <p class="mt-1 text-sm font-semibold uppercase tracking-wider text-gray-400">{{ $package['tagline'] }}</p>
                        <p class="mt-4 leading-relaxed text-gray-600 dark:text-gray-300">{{ $package['description'] }}</p>
                        <span class="mt-6 inline-flex items-center gap-1.5 text-sm font-semibold text-gray-900 dark:text-white">
                            Learn more
                            @svg('tabler-arrow-right', 'size-4 transition group-hover:translate-x-1 rtl:rotate-180 rtl:group-hover:-translate-x-1')
                        </span>
                    </div>

                    {{-- Illustrations --}}
                    <div class="relative mt-auto px-8 pb-8 {{ $package['slug'] === 'bolt' ? 'lg:mt-0 lg:flex lg:w-1/2 lg:items-center lg:p-10 lg:ps-0' : '' }}" aria-hidden="true">
                        @switch($package['slug'])
                            @case('bolt')
                                <div class="w-full rounded-2xl bg-gray-50 p-5 ring-1 ring-gray-900/5 transition duration-500 group-hover:-rotate-1 dark:bg-gray-950 dark:ring-white/10">
                                    <div class="mb-4 flex items-center justify-between">
                                        <div class="h-2.5 w-28 rounded-full bg-gray-300 dark:bg-gray-700"></div>
                                        <div class="flex gap-1">
                                            <span class="size-2 rounded-full bg-amber-400"></span>
                                            <span class="size-2 rounded-full bg-gray-300 dark:bg-gray-700"></span>
                                            <span class="size-2 rounded-full bg-gray-300 dark:bg-gray-700"></span>
                                        </div>
                                    </div>
                                    @foreach (['tabler-user' => 'w-3/5', 'tabler-mail' => 'w-4/5', 'tabler-list-check' => 'w-2/5'] as $fieldIcon => $width)
                                        <div class="mb-3 flex items-center gap-3 rounded-xl bg-white p-3 shadow-sm ring-1 ring-gray-900/5 transition duration-500 dark:bg-gray-900 dark:ring-white/10 {{ $loop->index === 1 ? 'group-hover:translate-x-3 group-hover:ring-amber-400/60 group-hover:shadow-lg' : '' }}">
                                            @svg('tabler-grip-vertical', 'size-4 text-gray-300 dark:text-gray-600')
                                            <span class="grid size-7 place-items-center rounded-lg bg-amber-500/10 text-amber-600">@svg($fieldIcon, 'size-4')</span>
                                            <div class="h-2 {{ $width }} rounded-full bg-gray-200 dark:bg-gray-700"></div>
                                        </div>
                                    @endforeach
                                    <div class="flex items-center justify-between pt-1">
                                        <div class="flex items-center gap-2">
                                            <span class="relative inline-flex h-5 w-9 items-center rounded-full bg-amber-500"><span class="ms-auto me-0.5 size-4 rounded-full bg-white shadow"></span></span>
                                            <span class="h-2 w-16 rounded-full bg-gray-200 dark:bg-gray-700"></span>
                                        </div>
                                        <span class="rounded-lg bg-gradient-to-r from-amber-500 to-orange-600 px-4 py-1.5 text-xs font-bold text-white shadow">Submit</span>
                                    </div>
                                </div>
                                @break

                            @case('translatable-pro')
                                <div class="rounded-2xl bg-gray-50 p-5 ring-1 ring-gray-900/5 dark:bg-gray-950 dark:ring-white/10">
                                    <div class="flex gap-1.5">
                                        @foreach (['EN', 'AR', 'FR', 'ES'] as $locale)
                                            <span class="rounded-lg px-2.5 py-1 text-xs font-bold {{ $loop->first ? 'bg-indigo-500 text-white shadow' : 'bg-white text-gray-500 ring-1 ring-gray-900/5 dark:bg-gray-900 dark:text-gray-400 dark:ring-white/10' }}">{{ $locale }}</span>
                                        @endforeach
                                    </div>
                                    <div class="mt-4 h-10 overflow-hidden">
                                        <div class="lz-slide-up title-font text-2xl font-extrabold text-gray-900 dark:text-white">
                                            <div class="h-10 leading-10">Hello, world</div>
                                            <div class="h-10 leading-10" dir="rtl">مرحباً بالعالم</div>
                                            <div class="h-10 leading-10">Bonjour, monde</div>
                                            <div class="h-10 leading-10">Hola, mundo</div>
                                        </div>
                                    </div>
                                </div>
                                @break

                            @case('sky')
                                <div class="space-y-2.5">
                                    @foreach ([0, 1] as $post)
                                        <div class="flex items-center gap-3 rounded-2xl bg-gray-50 p-3 ring-1 ring-gray-900/5 transition duration-500 dark:bg-gray-950 dark:ring-white/10 {{ $post === 0 ? 'group-hover:-translate-y-1' : 'group-hover:translate-y-1' }}">
                                            <div class="size-12 shrink-0 rounded-xl bg-gradient-to-br {{ $post === 0 ? 'from-sky-300 to-blue-500' : 'from-violet-300 to-fuchsia-500' }}"></div>
                                            <div class="flex-1 space-y-2">
                                                <div class="h-2.5 w-4/5 rounded-full bg-gray-300 dark:bg-gray-700"></div>
                                                <div class="h-2 w-1/2 rounded-full bg-gray-200 dark:bg-gray-800"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @break

                            @case('thunder')
                                <div class="space-y-2.5">
                                    <div class="flex items-end gap-2">
                                        <span class="size-7 shrink-0 rounded-full bg-gradient-to-br from-secondary-300 to-secondary-500"></span>
                                        <div class="rounded-2xl rounded-es-sm bg-gray-100 px-4 py-2.5 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-200">My order hasn't arrived 😕</div>
                                    </div>
                                    <div class="flex items-end justify-end gap-2 transition duration-500 group-hover:-translate-y-0.5">
                                        <div class="rounded-2xl rounded-ee-sm bg-gradient-to-r from-primary-500 to-emerald-600 px-4 py-2.5 text-xs font-medium text-white shadow">On it! Tracking sent ⚡</div>
                                        <span class="size-7 shrink-0 rounded-full bg-gradient-to-br from-primary-300 to-primary-600"></span>
                                    </div>
                                    <div class="flex items-center gap-1.5 ps-9">
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/10 px-2 py-0.5 text-[10px] font-bold uppercase text-emerald-600">@svg('tabler-check', 'size-3') Resolved</span>
                                    </div>
                                </div>
                                @break

                            @case('athena')
                                <div class="rounded-2xl bg-gray-50 p-4 ring-1 ring-gray-900/5 dark:bg-gray-950 dark:ring-white/10">
                                    <div class="grid grid-cols-7 gap-1.5">
                                        @foreach (range(1, 14) as $day)
                                            <span class="grid aspect-square place-items-center rounded-lg text-[10px] font-bold transition duration-300
                                                {{ $day === 9 ? 'bg-gradient-to-br from-secondary-400 to-rose-600 text-white shadow-lg group-hover:scale-110' : (in_array($day, [3, 4, 11]) ? 'bg-rose-500/10 text-rose-600' : 'bg-white text-gray-400 ring-1 ring-gray-900/5 dark:bg-gray-900 dark:ring-white/10') }}">
                                                {{ $day }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                                @break
                        @endswitch
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Developer tools --}}
        <div class="mt-20">
            <div class="lz-reveal flex items-center gap-4">
                <h3 class="title-font shrink-0 text-xl font-extrabold tracking-tight text-gray-950 dark:text-white">Developer tools & UI fields</h3>
                <div class="h-px flex-1 bg-gradient-to-r from-gray-900/10 to-transparent dark:from-white/10 rtl:bg-gradient-to-l"></div>
            </div>

            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($developerTools as $index => $tool)
                    <a
                        href="https://larazeus.com/{{ $tool['slug'] }}"
                        target="_blank"
                        rel="noreferrer"
                        class="lz-reveal lz-spotlight group flex items-center gap-4 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-900/5 transition duration-300 hover:-translate-y-1 hover:shadow-xl dark:bg-gray-900 dark:ring-white/10"
                        style="--d: {{ $index * 50 }}ms"
                    >
                        <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-primary-500/10 to-secondary-500/15 text-primary-600 transition duration-300 group-hover:from-primary-500 group-hover:to-secondary-500 group-hover:text-white dark:text-primary-400">
                            @svg($tool['icon'], 'size-6')
                        </span>
                        <span class="min-w-0">
                            <span class="block font-bold text-gray-900 dark:text-white">{{ $tool['name'] }}</span>
                            <span class="block truncate text-sm text-gray-500 dark:text-gray-400">{{ $tool['description'] }}</span>
                        </span>
                    </a>
                @endforeach

                <a href="https://larazeus.com" target="_blank" rel="noreferrer" class="lz-reveal group flex items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-gray-900/10 p-5 font-semibold text-gray-600 transition hover:border-primary-500/50 hover:text-primary-600 dark:border-white/10 dark:text-gray-300 dark:hover:text-primary-400" style="--d: 350ms">
                    @svg('tabler-plus', 'size-5 transition group-hover:rotate-90')
                    And many more
                </a>
            </div>
        </div>
    </div>
</section>
