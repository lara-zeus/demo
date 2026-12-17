@php
    $marqueeItems = collect($flagshipPackages)
        ->map(fn (array $package): array => ['name' => $package['name'], 'icon' => $package['icon']])
        ->merge(collect($developerTools)->map(fn (array $tool): array => ['name' => $tool['name'], 'icon' => $tool['icon']]))
        ->all();
@endphp

<section class="relative py-10">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="lz-reveal grid grid-cols-2 overflow-hidden rounded-3xl bg-gray-900/5 ring-1 ring-gray-900/5 dark:bg-white/5 dark:ring-white/10 lg:grid-cols-4" style="gap: 1px">
            @foreach ($stats as $stat)
                <div
                    x-data="{ current: 0, target: {{ $stat['value'] }} }"
                    x-intersect.once="
                        const start = performance.now()
                        const step = (now) => {
                            const progress = Math.min((now - start) / 1400, 1)
                            current = Math.round(target * (1 - Math.pow(1 - progress, 3)))
                            if (progress < 1) requestAnimationFrame(step)
                        }
                        requestAnimationFrame(step)
                    "
                    class="group bg-white px-6 py-8 text-center transition hover:bg-gray-50 dark:bg-gray-950 dark:hover:bg-gray-900 sm:py-10"
                >
                    <div class="title-font text-4xl font-extrabold tracking-tight text-gray-950 dark:text-white sm:text-5xl">
                        <span class="lz-gradient-text" x-text="current">{{ $stat['value'] }}</span><span class="text-gray-400">{{ $stat['suffix'] }}</span>
                    </div>
                    <div class="mt-2 text-sm font-medium text-gray-500 dark:text-gray-400">{{ $stat['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="lz-marquee-wrap relative mt-14 overflow-hidden [mask-image:linear-gradient(to_right,transparent,#000_12%,#000_88%,transparent)]" dir="ltr">
        <div class="lz-marquee flex w-max gap-4">
            @foreach ([1, 2] as $loopIndex)
                @foreach ($marqueeItems as $item)
                    <div class="flex items-center gap-3 rounded-2xl bg-white px-5 py-3 shadow-sm ring-1 ring-gray-900/5 dark:bg-gray-900 dark:ring-white/10" @if ($loopIndex === 2) aria-hidden="true" @endif>
                        <span class="grid size-8 place-items-center rounded-lg bg-gradient-to-br from-primary-500/15 to-secondary-500/15 text-primary-600 dark:text-primary-400">
                            @svg($item['icon'], 'size-4.5')
                        </span>
                        <span class="whitespace-nowrap text-sm font-semibold text-gray-700 dark:text-gray-200">{{ $item['name'] }}</span>
                    </div>
                @endforeach
            @endforeach
        </div>
    </div>
</section>
