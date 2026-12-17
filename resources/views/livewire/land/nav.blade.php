<header
    x-data="{ scrolled: false, open: false, dark: document.documentElement.classList.contains('dark') }"
    x-init="scrolled = window.scrollY > 12"
    @scroll.window.passive="scrolled = window.scrollY > 12"
    class="fixed inset-x-0 top-0 z-50 transition-all duration-500"
    :class="scrolled ? 'py-3' : 'py-5'"
>
    <nav
        class="mx-auto flex max-w-7xl items-center justify-between gap-6 rounded-2xl px-4 py-2.5 transition-all duration-500 sm:px-5"
        :class="scrolled ? 'mx-4 xl:mx-auto bg-white/90 dark:bg-gray-900/75 backdrop-blur-xl ring-1 ring-gray-900/5 dark:ring-white/10 shadow-lg shadow-gray-900/5' : 'bg-transparent'"
    >
        <a href="{{ route('land') }}" class="group flex items-center gap-2.5">
            <span class="relative grid size-10 place-items-center">
                <span class="absolute inset-0 rounded-xl bg-gradient-to-br from-secondary-400/40 to-primary-500/40 blur-md transition-opacity duration-500 group-hover:opacity-100 opacity-0"></span>
                <img src="{{ asset('images/zeus-logo.png') }}" alt="LaraZeus" class="relative size-9 transition-transform duration-500 group-hover:rotate-[-8deg] group-hover:scale-110">
            </span>
            <span class="title-font text-lg font-extrabold tracking-tight">Lara<span class="lz-gradient-text">Zeus</span></span>
        </a>

        <div class="hidden items-center gap-1 text-sm font-medium text-gray-600 dark:text-gray-300 lg:flex">
            @foreach (['ecosystems' => 'Ecosystems', 'packages' => 'Packages', 'why' => 'Why LaraZeus', 'roadmap' => 'Roadmap'] as $anchor => $label)
                <a href="#{{ $anchor }}" class="rounded-lg px-3.5 py-2 transition hover:bg-gray-900/5 hover:text-gray-950 dark:hover:bg-white/10 dark:hover:text-white">{{ $label }}</a>
            @endforeach
        </div>

        <div class="flex items-center gap-2">
            <button
                type="button"
                @click="dark = ! dark; document.documentElement.classList.toggle('dark', dark); localStorage.setItem('theme', dark ? 'dark' : 'light')"
                class="grid size-10 place-items-center rounded-xl text-gray-600 transition hover:bg-gray-900/5 hover:text-gray-950 dark:text-gray-300 dark:hover:bg-white/10 dark:hover:text-white"
                aria-label="Toggle dark mode"
            >
                <span x-show="! dark">@svg('tabler-moon', 'size-5')</span>
                <span x-show="dark" x-cloak>@svg('tabler-sun', 'size-5')</span>
            </button>

            <a href="https://github.com/lara-zeus" target="_blank" rel="noreferrer" class="hidden size-10 place-items-center rounded-xl text-gray-600 transition hover:bg-gray-900/5 hover:text-gray-950 dark:text-gray-300 dark:hover:bg-white/10 dark:hover:text-white sm:grid" aria-label="GitHub">
                @svg('tabler-brand-github', 'size-5')
            </a>

            <a href="#packages" class="lz-shine hidden items-center gap-1.5 rounded-xl bg-gray-950 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-gray-950/20 transition hover:-translate-y-0.5 hover:shadow-xl dark:bg-white dark:text-gray-950 sm:inline-flex">
                Get started
                @svg('tabler-arrow-right', 'size-4 rtl:rotate-180')
            </a>

            <button type="button" @click="open = ! open" class="grid size-10 place-items-center rounded-xl text-gray-700 hover:bg-gray-900/5 dark:text-gray-200 dark:hover:bg-white/10 lg:hidden" aria-label="Menu">
                <span x-show="! open">@svg('tabler-menu-2', 'size-5')</span>
                <span x-show="open" x-cloak>@svg('tabler-x', 'size-5')</span>
            </button>
        </div>
    </nav>

    <div
        x-show="open"
        x-cloak
        x-transition.origin.top
        @click.outside="open = false"
        class="mx-4 mt-2 rounded-2xl bg-white/90 p-2 shadow-xl ring-1 ring-gray-900/5 backdrop-blur-xl dark:bg-gray-900/90 dark:ring-white/10 lg:hidden"
    >
        @foreach (['ecosystems' => 'Ecosystems', 'packages' => 'Packages', 'why' => 'Why LaraZeus', 'roadmap' => 'Roadmap'] as $anchor => $label)
            <a href="#{{ $anchor }}" @click="open = false" class="block rounded-xl px-4 py-3 text-sm font-medium text-gray-700 hover:bg-gray-900/5 dark:text-gray-200 dark:hover:bg-white/10">{{ $label }}</a>
        @endforeach
    </div>
</header>
