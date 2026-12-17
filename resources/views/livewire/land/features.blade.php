<section id="why" class="lz-noise relative isolate scroll-mt-24 overflow-hidden bg-gray-950 py-24 text-white sm:py-32">
    <div class="absolute inset-0 -z-10">
        <div class="lz-grid absolute inset-0 opacity-50 [mask-image:radial-gradient(ellipse_80%_60%_at_50%_50%,#000_30%,transparent_100%)]"></div>
        <div class="lz-blob absolute -left-40 top-0 size-[32rem] rounded-full bg-primary-500/20 blur-[120px]"></div>
        <div class="lz-blob absolute -right-40 bottom-0 size-[32rem] rounded-full bg-secondary-500/20 blur-[120px]" style="animation-delay: -9s"></div>
    </div>

    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <div class="lz-reveal inline-flex items-center gap-2 rounded-full bg-white/5 px-4 py-1.5 text-sm font-semibold text-primary-300 ring-1 ring-inset ring-white/10">
                @svg('tabler-bolt', 'size-4')
                Why developers choose LaraZeus
            </div>
            <h2 class="lz-reveal title-font mt-6 text-4xl font-extrabold tracking-tight sm:text-6xl" style="--d: 80ms">
                Built with care.
                <span class="lz-gradient-text">Designed to ship.</span>
            </h2>
            <p class="lz-reveal mt-6 text-lg leading-relaxed text-gray-400" style="--d: 160ms">
                Every package follows the same principles — so once you know one, you know them all.
            </p>
        </div>

        <div class="mt-16 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($features as $index => $feature)
                <div
                    class="lz-reveal lz-spotlight group relative overflow-hidden rounded-[2rem] bg-white/[0.03] p-8 ring-1 ring-white/10 backdrop-blur transition duration-500 hover:-translate-y-1 hover:bg-white/[0.06] hover:ring-white/20 sm:p-10"
                    style="--lz-spot: rgb(69 179 157 / .18); --d: {{ ($index % 3) * 100 }}ms"
                >
                    <span class="title-font pointer-events-none absolute -right-2 -top-6 text-[7rem] font-extrabold leading-none text-white/[0.03] transition duration-500 group-hover:text-white/[0.07]">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>

                    <div class="relative grid size-16 place-items-center">
                        <span class="absolute inset-0 rounded-2xl bg-gradient-to-br from-primary-400 to-secondary-400 opacity-30 blur-xl transition duration-500 group-hover:opacity-70"></span>
                        <span class="relative grid size-16 place-items-center rounded-2xl bg-gradient-to-br from-primary-400/20 to-secondary-400/20 text-white ring-1 ring-white/15">
                            @svg($feature['icon'], 'size-8 transition-transform duration-500 group-hover:scale-110')
                        </span>
                    </div>

                    <h3 class="title-font relative mt-8 text-xl font-bold tracking-tight">{{ $feature['title'] }}</h3>
                    <p class="relative mt-3 leading-relaxed text-gray-400">{{ $feature['description'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
