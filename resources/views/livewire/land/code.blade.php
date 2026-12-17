@php
    $k = 'text-violet-400';
    $c = 'text-sky-300';
    $s = 'text-emerald-300';
    $m = 'text-amber-200';
    $g = 'text-gray-500';

    $steps = [
        [
            'title' => 'Install',
            'description' => 'One Composer command and an installer that publishes everything you need.',
            'icon' => 'tabler-download',
            'file' => 'Terminal',
            'code' => [
                "<span class=\"text-primary-400\">❯</span> <span class=\"{$k}\">composer</span> require <span class=\"{$s}\">lara-zeus/bolt</span>",
                "<span class=\"{$g}\">  ✓ Package operations: 1 install</span>",
                '',
                "<span class=\"text-primary-400\">❯</span> <span class=\"{$k}\">php</span> artisan <span class=\"{$s}\">bolt:install</span>",
                "<span class=\"{$g}\">  ✓ Config, migrations & assets published</span>",
            ],
        ],
        [
            'title' => 'Register',
            'description' => 'Add the plugin to your Filament panel. Native look and feel, instantly.',
            'icon' => 'tabler-plug-connected',
            'file' => 'AdminPanelProvider.php',
            'code' => [
                "<span class=\"{$k}\">public function</span> <span class=\"{$m}\">panel</span>(<span class=\"{$c}\">Panel</span> \$panel): <span class=\"{$c}\">Panel</span>",
                '{',
                "    <span class=\"{$k}\">return</span> \$panel",
                "        -><span class=\"{$m}\">plugins</span>([",
                "            <span class=\"{$c}\">BoltPlugin</span>::<span class=\"{$m}\">make</span>(),",
                "            <span class=\"{$c}\">SkyPlugin</span>::<span class=\"{$m}\">make</span>(),",
                "            <span class=\"{$c}\">ThunderPlugin</span>::<span class=\"{$m}\">make</span>(),",
                '        ]);',
                '}',
            ],
        ],
        [
            'title' => 'Ship',
            'description' => 'Hook into events to automate workflows — then ship it to production.',
            'icon' => 'tabler-rocket',
            'file' => 'AppServiceProvider.php',
            'code' => [
                "<span class=\"{$c}\">Event</span>::<span class=\"{$m}\">listen</span>(<span class=\"{$k}\">function</span> (<span class=\"{$c}\">FormSent</span> \$event) {",
                "    <span class=\"{$g}\">// notify, sync a CRM, trigger a workflow…</span>",
                "    \$team-><span class=\"{$m}\">notify</span>(<span class=\"{$k}\">new</span> <span class=\"{$c}\">NewResponse</span>(\$event->response));",
                '});',
                '',
                "<span class=\"{$g}\">// ⚡ That's it. You're live.</span>",
            ],
        ],
    ];
@endphp

<section class="relative py-24 sm:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div
            x-data="{ active: 0, total: {{ count($steps) }}, paused: false }"
            x-init="setInterval(() => { if (! paused) active = (active + 1) % total }, 5000)"
            @mouseenter="paused = true"
            @mouseleave="paused = false"
            class="grid items-center gap-12 lg:grid-cols-2 lg:gap-20"
        >
            <div>
                <div class="lz-reveal inline-flex items-center gap-2 rounded-full bg-indigo-500/10 px-4 py-1.5 text-sm font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-500/20 dark:text-indigo-300">
                    @svg('tabler-terminal-2', 'size-4')
                    Developer experience
                </div>
                <h2 class="lz-reveal title-font mt-6 text-4xl font-extrabold tracking-tight text-gray-950 dark:text-white sm:text-5xl" style="--d: 80ms">
                    From <span class="lz-gradient-text">zero to shipped</span> in three steps.
                </h2>
                <p class="lz-reveal mt-6 text-lg leading-relaxed text-gray-600 dark:text-gray-300" style="--d: 160ms">
                    No boilerplate, no glue code, no guesswork. Clean conventions that stay out of your way.
                </p>

                <div class="mt-10 space-y-3">
                    @foreach ($steps as $index => $step)
                        <button
                            type="button"
                            @click="active = {{ $index }}"
                            class="lz-reveal group relative flex w-full items-start gap-5 overflow-hidden rounded-2xl p-5 text-start transition duration-300"
                            :class="active === {{ $index }} ? 'bg-white shadow-xl shadow-gray-900/5 ring-1 ring-gray-900/5 dark:bg-gray-900 dark:ring-white/10' : 'hover:bg-gray-900/[0.03] dark:hover:bg-white/[0.03]'"
                            style="--d: {{ 200 + $index * 80 }}ms"
                        >
                            <span
                                class="grid size-12 shrink-0 place-items-center rounded-xl transition duration-300"
                                :class="active === {{ $index }} ? 'bg-gradient-to-br from-primary-500 to-secondary-500 text-white shadow-lg shadow-primary-500/30' : 'bg-gray-900/5 text-gray-500 dark:bg-white/5 dark:text-gray-400'"
                            >
                                @svg($step['icon'], 'size-6')
                            </span>
                            <span>
                                <span class="flex items-center gap-2 text-lg font-bold text-gray-900 dark:text-white">
                                    <span class="font-mono-code text-sm text-gray-400">0{{ $index + 1 }}</span>
                                    {{ $step['title'] }}
                                </span>
                                <span class="mt-1 block text-gray-600 dark:text-gray-400">{{ $step['description'] }}</span>
                            </span>
                            <span class="absolute inset-x-0 bottom-0 h-0.5 bg-gray-900/5 dark:bg-white/5" x-show="active === {{ $index }}">
                                <span
                                    class="block h-full origin-left bg-gradient-to-r from-primary-500 to-secondary-500 rtl:origin-right"
                                    x-show="active === {{ $index }}"
                                    x-transition:enter="transition-transform ease-linear duration-[5000ms]"
                                    x-transition:enter-start="scale-x-0"
                                    x-transition:enter-end="scale-x-100"
                                    :class="paused && 'opacity-0'"
                                ></span>
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Code window --}}
            <div class="lz-reveal relative" style="--d: 200ms">
                <div class="absolute -inset-8 rounded-[3rem] bg-gradient-to-br from-primary-400/30 via-indigo-400/20 to-secondary-400/30 opacity-70 blur-3xl"></div>

                <div class="lz-border-glow relative overflow-hidden rounded-3xl bg-gray-950 shadow-2xl ring-1 ring-white/10" dir="ltr" style="--lz-glow: #6366f1; --lz-glow-2: #45B39D">
                    <div class="flex items-center gap-4 border-b border-white/10 bg-white/[0.02] px-5 py-3.5">
                        <div class="flex gap-1.5">
                            <span class="size-3 rounded-full bg-[#ff5f57]"></span>
                            <span class="size-3 rounded-full bg-[#febc2e]"></span>
                            <span class="size-3 rounded-full bg-[#28c840]"></span>
                        </div>
                        <div class="flex gap-1 overflow-x-auto">
                            @foreach ($steps as $index => $step)
                                <button
                                    type="button"
                                    @click="active = {{ $index }}"
                                    class="whitespace-nowrap rounded-lg px-3 py-1.5 text-xs font-medium transition"
                                    :class="active === {{ $index }} ? 'bg-white/10 text-white' : 'text-gray-500 hover:text-gray-300'"
                                >{{ $step['file'] }}</button>
                            @endforeach
                        </div>
                    </div>

                    <div class="relative min-h-[22rem] p-6 sm:p-8">
                        @foreach ($steps as $index => $step)
                            <pre
                                x-show="active === {{ $index }}"
                                @if ($index > 0) x-cloak @endif
                                x-transition:enter="transition duration-500 ease-out"
                                x-transition:enter-start="opacity-0 translate-y-3"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="font-mono-code overflow-x-auto !rounded-none text-[13px] leading-7 text-gray-200 sm:text-sm"
                            ><code>@foreach ($step['code'] as $lineNumber => $line)<span class="me-5 inline-block w-5 select-none text-end text-gray-600">{{ $lineNumber + 1 }}</span>{!! $line !!}
@endforeach</code></pre>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
