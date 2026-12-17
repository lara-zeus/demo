<section class="relative py-24 sm:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="lz-reveal lz-noise lz-border-glow relative isolate overflow-hidden rounded-[2.5rem] bg-gray-950 px-6 py-20 text-center shadow-2xl sm:px-16 sm:py-28">
            <div class="absolute inset-0 -z-10">
                <div class="lz-grid absolute inset-0 opacity-40 [mask-image:radial-gradient(ellipse_at_center,#000_20%,transparent_70%)]"></div>
                <div class="lz-blob absolute left-1/2 top-1/2 size-[40rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-gradient-to-br from-secondary-500/30 via-primary-500/25 to-indigo-500/30 blur-[100px]"></div>
            </div>

            {{-- Decorative orbit icons --}}
            <div class="pointer-events-none absolute left-[8%] top-[18%] hidden text-indigo-400/60 lg:block lz-float">@svg('tabler-brand-php', 'size-14')</div>
            <div class="pointer-events-none absolute right-[10%] top-[24%] hidden text-orange-400/60 lg:block lz-float" style="animation-delay: -2s">@svg('tabler-brand-rust', 'size-12')</div>
            <div class="pointer-events-none absolute bottom-[18%] left-[14%] hidden text-cyan-400/60 lg:block lz-float" style="animation-delay: -4s">@svg('tabler-brand-golang', 'size-14')</div>
            <div class="pointer-events-none absolute bottom-[20%] right-[14%] hidden text-amber-300/60 lg:block lz-float" style="animation-delay: -3s">@svg('tabler-bolt', 'size-12')</div>

            <img src="{{ asset('images/zeus-logo.png') }}" alt="" class="lz-float mx-auto size-20 drop-shadow-[0_0_30px_rgba(69,179,157,.6)]">

            <h2 class="title-font mx-auto mt-8 max-w-3xl text-4xl font-extrabold tracking-tight text-white sm:text-6xl">
                Ready to build something
                <span class="lz-gradient-text">legendary?</span>
            </h2>
            <p class="mx-auto mt-6 max-w-xl text-lg leading-relaxed text-gray-300">
                Join developers shipping faster with LaraZeus. Start free with our open-source packages, upgrade when you need more power.
            </p>

            <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
                <a href="https://larazeus.com" target="_blank" rel="noreferrer" class="lz-shine group inline-flex items-center gap-2 rounded-2xl bg-white px-8 py-4 text-base font-bold text-gray-950 shadow-2xl shadow-white/20 transition hover:-translate-y-0.5 hover:shadow-white/30">
                    Start building for free
                    @svg('tabler-arrow-right', 'size-5 transition group-hover:translate-x-1 rtl:rotate-180 rtl:group-hover:-translate-x-1')
                </a>
                <a href="{{ url('/admin') }}" class="inline-flex items-center gap-2 rounded-2xl px-8 py-4 text-base font-semibold text-white ring-1 ring-white/20 transition hover:bg-white/10">
                    @svg('tabler-player-play', 'size-5')
                    Try the live demo
                </a>
            </div>

            <div class="mt-10 flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-sm text-gray-400">
                @foreach (['Open-source core', 'Premium support', 'RTL-ready', 'Filament v5'] as $assurance)
                    <span class="inline-flex items-center gap-2">@svg('tabler-circle-check', 'size-4 text-primary-400') {{ $assurance }}</span>
                @endforeach
            </div>
        </div>
    </div>
</section>
