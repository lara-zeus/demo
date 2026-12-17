<footer class="relative border-t border-gray-900/5 dark:border-white/10">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-6 px-6 py-10 sm:flex-row lg:px-8">
        <a href="{{ route('land') }}" class="flex items-center gap-2.5">
            <img src="{{ asset('images/zeus-logo.png') }}" alt="LaraZeus" class="size-8">
            <span class="title-font font-extrabold tracking-tight">Lara<span class="lz-gradient-text">Zeus</span></span>
        </a>

        <p class="text-sm text-gray-500 dark:text-gray-400">
            &copy; {{ now()->year }} LaraZeus. Crafted with ⚡ for PHP, Rust & Go developers.
        </p>

        <div class="flex items-center gap-1">
            @foreach (['tabler-brand-github' => 'https://github.com/lara-zeus', 'tabler-brand-x' => 'https://twitter.com/atmonshi', 'tabler-world' => 'https://larazeus.com'] as $icon => $link)
                <a href="{{ $link }}" target="_blank" rel="noreferrer" class="grid size-10 place-items-center rounded-xl text-gray-500 transition hover:bg-gray-900/5 hover:text-gray-950 dark:text-gray-400 dark:hover:bg-white/10 dark:hover:text-white">
                    @svg($icon, 'size-5')
                </a>
            @endforeach
        </div>
    </div>
</footer>
