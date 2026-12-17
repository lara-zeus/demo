@php
    $terminalTabs = [
        ['key' => 'php', 'label' => 'PHP', 'icon' => 'tabler-brand-php', 'prompt' => 'composer require lara-zeus/bolt', 'output' => '✓ lara-zeus/bolt installed — ready to ship', 'tone' => 'text-emerald-400'],
        ['key' => 'rust', 'label' => 'Rust', 'icon' => 'tabler-brand-rust', 'prompt' => 'cargo add zeus', 'output' => '◷ Planned — crates are on the roadmap', 'tone' => 'text-amber-400'],
        ['key' => 'go', 'label' => 'Go', 'icon' => 'tabler-brand-golang', 'prompt' => 'go get github.com/lara-zeus/zeus', 'output' => '◷ Planned — modules are on the roadmap', 'tone' => 'text-cyan-400'],
    ];

    $rotatingWords = [
        ['text' => 'Laravel', 'class' => 'from-secondary-400 via-rose-400 to-orange-400'],
        ['text' => 'Filament', 'class' => 'from-amber-400 via-yellow-400 to-orange-400'],
        ['text' => 'Rust', 'class' => 'from-orange-500 via-amber-500 to-red-500'],
        ['text' => 'Go', 'class' => 'from-cyan-400 via-sky-400 to-primary-400'],
    ];
@endphp

<section class="lz-noise relative isolate overflow-hidden pt-32 pb-20 sm:pt-40 lg:pb-28">
    {{-- Background --}}
    <div class="absolute inset-0 -z-10">
        <div class="lz-grid absolute inset-0"></div>
        <div class="lz-blob absolute -top-40 left-[10%] size-[36rem] rounded-full bg-primary-400/25 blur-[120px] dark:bg-primary-500/20"></div>
        <div class="lz-blob absolute -top-20 right-[5%] size-[30rem] rounded-full bg-secondary-400/30 blur-[120px] dark:bg-secondary-500/15" style="animation-delay: -6s"></div>
        <div class="lz-blob absolute top-[40%] left-[40%] size-[26rem] rounded-full bg-indigo-400/20 blur-[120px] dark:bg-indigo-500/15" style="animation-delay: -12s"></div>
        <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-b from-transparent to-white dark:to-gray-950"></div>
    </div>

    <div class="mx-auto grid max-w-7xl items-center gap-16 px-6 lg:grid-cols-12 lg:gap-8 lg:px-8">
        {{-- Copy --}}
        <div class="lg:col-span-7">
            <a href="https://larazeus.com/translatable-pro" target="_blank" rel="noreferrer" class="lz-reveal group inline-flex items-center gap-2 rounded-full bg-white/70 py-1 ps-1 pe-4 text-sm font-medium text-gray-700 shadow-sm ring-1 ring-gray-900/10 backdrop-blur transition hover:ring-primary-500/40 dark:bg-white/5 dark:text-gray-200 dark:ring-white/10">
                <span class="inline-flex items-center gap-1 rounded-full bg-gradient-to-r from-rose-500 to-emerald-600 px-2.5 py-0.5 text-xs font-bold text-white shadow-sm">
                    @svg('tabler-sparkles', 'size-3.5')
                    New
                </span>
                Translatable Pro is here
                @svg('tabler-arrow-right', 'size-4 text-gray-400 transition group-hover:translate-x-1 rtl:rotate-180 rtl:group-hover:-translate-x-1')
            </a>

            <h1 class="lz-reveal title-font mt-8 text-5xl font-extrabold leading-[1.05] tracking-tight text-gray-950 dark:text-white sm:text-6xl xl:text-7xl" style="--d: 80ms">
                Thunder-fast packages,
                <br class="hidden sm:block">
                crafted for
                <span
                    x-data="{ index: 0, total: {{ count($rotatingWords) }} }"
                    x-init="setInterval(() => index = (index + 1) % total, 2600)"
                    class="relative inline-grid align-bottom"
                >
                    @foreach ($rotatingWords as $wordIndex => $word)
                        <span
                            x-show="index === {{ $wordIndex }}"
                            @if ($wordIndex > 0) x-cloak @endif
                            x-transition:enter="transition duration-700 ease-[cubic-bezier(.16,1,.3,1)]"
                            x-transition:enter-start="opacity-0 translate-y-8 blur-md"
                            x-transition:enter-end="opacity-100 translate-y-0 blur-0"
                            x-transition:leave="transition duration-300 ease-in"
                            x-transition:leave-start="opacity-100 translate-y-0 blur-0"
                            x-transition:leave-end="opacity-0 -translate-y-8 blur-md"
                            class="[grid-area:1/1] bg-gradient-to-r {{ $word['class'] }} bg-clip-text pb-2 text-transparent"
                        >{{ $word['text'] }}.</span>
                    @endforeach
                </span>
            </h1>

            <p class="lz-reveal mt-6 max-w-2xl text-lg leading-relaxed text-gray-600 dark:text-gray-300 sm:text-xl" style="--d: 160ms">
                LaraZeus builds production-ready open-source and premium plugins, kits, and UI components that help you ship better applications faster — customizable, RTL-ready, and a joy to configure.
            </p>

            <div class="lz-reveal mt-10 flex flex-col gap-4 sm:flex-row sm:items-center" style="--d: 240ms">
                <a href="#packages" class="lz-shine group relative inline-flex items-center justify-center gap-2 rounded-2xl bg-gray-950 px-7 py-4 text-base font-semibold text-white shadow-2xl shadow-primary-500/20 transition hover:-translate-y-0.5 dark:bg-white dark:text-gray-950">
                    <span class="absolute -inset-px -z-10 rounded-2xl bg-gradient-to-r from-secondary-400 via-primary-400 to-indigo-400 opacity-60 blur-lg transition group-hover:opacity-100"></span>
                    Explore packages
                    @svg('tabler-arrow-right', 'size-5 transition group-hover:translate-x-1 rtl:rotate-180 rtl:group-hover:-translate-x-1')
                </a>

                <a href="https://github.com/lara-zeus" target="_blank" rel="noreferrer" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-white/70 px-7 py-4 text-base font-semibold text-gray-900 ring-1 ring-gray-900/10 backdrop-blur transition hover:-translate-y-0.5 hover:bg-white hover:ring-gray-900/20 dark:bg-white/5 dark:text-white dark:ring-white/15 dark:hover:bg-white/10">
                    @svg('tabler-brand-github', 'size-5')
                    Star on GitHub
                </a>
            </div>

            {{-- Terminal --}}
            <div
                x-data="{
                    tabs: @js($terminalTabs),
                    active: 0,
                    typed: '',
                    done: false,
                    copied: false,
                    timer: null,
                    type() {
                        clearInterval(this.timer)
                        this.typed = ''
                        this.done = false
                        const text = this.tabs[this.active].prompt
                        let i = 0
                        this.timer = setInterval(() => {
                            this.typed = text.slice(0, ++i)
                            if (i >= text.length) { clearInterval(this.timer); setTimeout(() => this.done = true, 250) }
                        }, 38)
                    },
                    select(index) { this.active = index; this.type() },
                    copy() {
                        navigator.clipboard?.writeText(this.tabs[this.active].prompt)
                        this.copied = true
                        setTimeout(() => this.copied = false, 1600)
                    },
                }"
                x-init="setTimeout(() => type(), 600)"
                class="lz-reveal mt-12 max-w-xl"
                style="--d: 320ms"
                dir="ltr"
            >
                <div class="lz-border-glow overflow-hidden rounded-2xl bg-gray-950 shadow-2xl shadow-gray-950/30 ring-1 ring-white/10">
                    <div class="flex items-center justify-between border-b border-white/10 px-4 py-2.5">
                        <div class="flex items-center gap-1.5">
                            <span class="size-3 rounded-full bg-[#ff5f57]"></span>
                            <span class="size-3 rounded-full bg-[#febc2e]"></span>
                            <span class="size-3 rounded-full bg-[#28c840]"></span>
                        </div>

                        <div class="flex items-center gap-1 rounded-lg bg-white/5 p-1">
                            <template x-for="(tab, index) in tabs" :key="tab.key">
                                <button
                                    type="button"
                                    @click="select(index)"
                                    class="rounded-md px-3 py-1 text-xs font-semibold transition"
                                    :class="active === index ? 'bg-white/15 text-white' : 'text-gray-400 hover:text-white'"
                                    x-text="tab.label"
                                ></button>
                            </template>
                        </div>

                        <button type="button" @click="copy()" class="grid size-7 place-items-center rounded-md text-gray-400 transition hover:bg-white/10 hover:text-white" aria-label="Copy command">
                            <span x-show="! copied">@svg('tabler-copy', 'size-4')</span>
                            <span x-show="copied" x-cloak>@svg('tabler-check', 'size-4 text-emerald-400')</span>
                        </button>
                    </div>

                    <div class="font-mono-code space-y-2 px-5 py-5 text-sm">
                        <div class="flex items-center gap-2 text-gray-100">
                            <span class="text-primary-400">❯</span>
                            <span x-text="typed"></span><span class="lz-caret -ms-1 inline-block h-5 w-2 bg-gray-300" x-show="! done"></span>
                        </div>
                        <div
                            x-show="done"
                            x-transition:enter="transition duration-500"
                            x-transition:enter-start="opacity-0 translate-y-1"
                            class="text-sm"
                            :class="tabs[active].tone"
                            x-text="tabs[active].output"
                            x-cloak
                        ></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Orbit visual --}}
        <div class="relative hidden lg:col-span-5 lg:block">
            <div class="lz-reveal relative mx-auto aspect-square w-full max-w-[34rem]" style="--d: 200ms">
                {{-- Rings --}}
                <div class="absolute inset-0 rounded-full border border-dashed border-gray-900/10 dark:border-white/10"></div>
                <div class="absolute inset-[14%] rounded-full border border-gray-900/10 dark:border-white/10"></div>
                <div class="absolute inset-[30%] rounded-full border border-dashed border-gray-900/10 dark:border-white/10"></div>
                <div class="absolute inset-[14%] rounded-full bg-gradient-to-br from-primary-400/10 via-transparent to-secondary-400/10"></div>

                {{-- Center logo --}}
                <div class="absolute inset-[37%] grid place-items-center">
                    <span class="lz-ping-soft absolute inset-0 rounded-full bg-gradient-to-br from-secondary-400/40 to-primary-400/40"></span>
                    <span class="absolute -inset-6 rounded-full bg-gradient-to-br from-secondary-400/40 to-primary-500/40 blur-2xl"></span>
                    <div class="lz-float relative grid size-full place-items-center rounded-[2rem] bg-white/80 shadow-2xl shadow-primary-500/20 ring-1 ring-gray-900/5 backdrop-blur-xl dark:bg-gray-900/80 dark:ring-white/10">
                        <img src="{{ asset('images/zeus-logo.png') }}" alt="" class="size-3/5 drop-shadow-xl">
                    </div>
                </div>

                {{-- Outer orbit: languages --}}
                <div class="lz-orbit absolute inset-0">
                    @foreach ($ecosystems as $index => $item)
                        @php
                            $ecosystem = $item['ecosystem'];
                            $tile = match ($ecosystem) {
                                \App\Enums\Ecosystem::Php => 'from-indigo-500 to-violet-600 shadow-indigo-500/40',
                                \App\Enums\Ecosystem::Rust => 'from-orange-500 to-amber-600 shadow-orange-500/40',
                                \App\Enums\Ecosystem::Go => 'from-cyan-400 to-sky-600 shadow-cyan-500/40',
                            };
                            $angle = $index * 120;
                        @endphp
                        <div class="absolute inset-0" style="transform: rotate({{ $angle }}deg)">
                            <div class="absolute left-1/2 top-0 -translate-x-1/2 -translate-y-1/2">
                                <div class="lz-orbit-reverse">
                                    <div style="transform: rotate(-{{ $angle }}deg)">
                                        <div class="grid size-16 place-items-center rounded-2xl bg-gradient-to-br {{ $tile }} text-white shadow-xl ring-4 ring-white dark:ring-gray-950">
                                            @svg($ecosystem->getIcon(), 'size-9')
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Inner orbit: packages --}}
                <div class="lz-orbit-reverse absolute inset-[14%]" style="animation-duration: 40s">
                    @foreach (['tabler-forms', 'tabler-news', 'tabler-ticket', 'tabler-calendar-event', 'tabler-language'] as $index => $icon)
                        @php $angle = $index * 72 + 36; @endphp
                        <div class="absolute inset-0" style="transform: rotate({{ $angle }}deg)">
                            <div class="absolute left-1/2 top-0 -translate-x-1/2 -translate-y-1/2">
                                <div class="lz-orbit" style="animation-duration: 40s">
                                    <div style="transform: rotate(-{{ $angle }}deg)">
                                        <div class="grid size-11 place-items-center rounded-xl bg-white text-gray-700 shadow-lg ring-1 ring-gray-900/5 dark:bg-gray-800 dark:text-gray-200 dark:ring-white/10">
                                            @svg($icon, 'size-5')
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Floating toasts --}}
                <div class="lz-float absolute -left-12 top-0 z-10 flex items-center gap-3 rounded-2xl bg-white/90 px-4 py-3 shadow-xl ring-1 ring-gray-900/5 backdrop-blur dark:bg-gray-900/90 dark:ring-white/10" style="animation-delay: -2s">
                    <span class="grid size-9 place-items-center rounded-xl bg-emerald-500/15 text-emerald-500">@svg('tabler-circle-check', 'size-5')</span>
                    <div class="text-xs">
                        <div class="font-bold text-gray-900 dark:text-white">Form published</div>
                        <div class="text-gray-500 dark:text-gray-400">via Bolt Pro</div>
                    </div>
                </div>

                <div class="lz-float absolute -right-10 bottom-0 z-10 flex items-center gap-3 rounded-2xl bg-white/90 px-4 py-3 shadow-xl ring-1 ring-gray-900/5 backdrop-blur dark:bg-gray-900/90 dark:ring-white/10" style="animation-delay: -4s">
                    <span class="grid size-9 place-items-center rounded-xl bg-indigo-500/15 text-indigo-500">@svg('tabler-language', 'size-5')</span>
                    <div class="text-xs">
                        <div class="font-bold text-gray-900 dark:text-white">EN · AR · FR · ES</div>
                        <div class="text-gray-500 dark:text-gray-400">Translatable Pro</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
