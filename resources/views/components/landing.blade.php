<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ (app()->getLocale() === 'ar') ? 'rtl' : 'ltr' }}" class="antialiased scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="application-name" content="{{ config('app.name') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon/favicon-16x16.png') }}">
    <link rel="icon" href="{{ asset('favicon.ico?v=0.1') }}">

    @php
        seo()
            ->title('LaraZeus — Packages for PHP, Rust & Go')
            ->description('Production-ready open-source and premium packages for Laravel & FilamentPHP, with Rust and Go on the way.')
            ->site('https://larazeus.com/')
            ->image(asset('images/demo-banner.png'))
            ->twitter()
            ->twitterCreator('atmonshi')
            ->twitterSite('https://twitter.com/atmonshi')
            ->favicon()
            ->withUrl();
    @endphp

    <x-seo::meta />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Karla:wght@300..800&family=Almarai:wght@300;400;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <script>
        (() => {
            const theme = localStorage.getItem('theme')

            if ((theme === 'dark') || (! theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark')
            }
        })()
    </script>

    @filamentStyles
    @vite(['resources/css/app.css'])

    <style>
        [x-cloak] { display: none !important; }

        .font-mono-code { font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace; }

        /* ---------- Backgrounds ---------- */
        .lz-grid {
            background-image:
                linear-gradient(to right, rgb(148 163 184 / .14) 1px, transparent 1px),
                linear-gradient(to bottom, rgb(148 163 184 / .14) 1px, transparent 1px);
            background-size: 56px 56px;
            mask-image: radial-gradient(ellipse 70% 60% at 50% 0%, #000 40%, transparent 100%);
        }
        .lz-dots {
            background-image: radial-gradient(rgb(148 163 184 / .35) 1px, transparent 1px);
            background-size: 22px 22px;
        }
        .lz-noise::after {
            content: '';
            position: absolute;
            inset: 0;
            pointer-events: none;
            opacity: .035;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        }

        /* ---------- Text ---------- */
        .lz-gradient-text {
            background: linear-gradient(100deg, #F1948A 0%, #e8a87c 25%, #45B39D 55%, #6366f1 80%, #F1948A 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: lz-gradient 8s linear infinite;
        }

        /* ---------- Keyframes ---------- */
        @keyframes lz-gradient { to { background-position: 200% center; } }
        @keyframes lz-blob {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(40px, -60px) scale(1.12); }
            66% { transform: translate(-30px, 30px) scale(.92); }
        }
        @keyframes lz-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-14px); }
        }
        @keyframes lz-orbit { to { transform: rotate(360deg); } }
        @keyframes lz-orbit-reverse { to { transform: rotate(-360deg); } }
        @keyframes lz-marquee { to { transform: translateX(-50%); } }
        @keyframes lz-shine { to { transform: translateX(250%) skewX(-20deg); } }
        @keyframes lz-spin-border { to { --lz-angle: 360deg; } }
        @keyframes lz-beam {
            0% { transform: translateX(-100%); opacity: 0; }
            20%, 80% { opacity: 1; }
            100% { transform: translateX(400%); opacity: 0; }
        }
        @keyframes lz-ping-soft {
            0% { transform: scale(1); opacity: .6; }
            100% { transform: scale(2.4); opacity: 0; }
        }
        @keyframes lz-caret { 50% { opacity: 0; } }
        @keyframes lz-bar { 0%, 100% { transform: scaleY(.35); } 50% { transform: scaleY(1); } }
        @keyframes lz-slide-up {
            0%, 20% { transform: translateY(0); }
            25%, 45% { transform: translateY(-25%); }
            50%, 70% { transform: translateY(-50%); }
            75%, 95% { transform: translateY(-75%); }
            100% { transform: translateY(-75%); }
        }

        .lz-blob { animation: lz-blob 18s ease-in-out infinite; }
        .lz-float { animation: lz-float 6s ease-in-out infinite; }
        .lz-orbit { animation: lz-orbit 30s linear infinite; }
        .lz-orbit-reverse { animation: lz-orbit-reverse 30s linear infinite; }
        .lz-marquee { animation: lz-marquee 40s linear infinite; }
        .lz-marquee-wrap:hover .lz-marquee { animation-play-state: paused; }
        .lz-caret { animation: lz-caret 1s steps(1) infinite; }
        .lz-ping-soft { animation: lz-ping-soft 2.4s cubic-bezier(0, 0, .2, 1) infinite; }
        .lz-bar { animation: lz-bar 1.6s ease-in-out infinite; transform-origin: bottom; }
        .lz-beam { animation: lz-beam 4s ease-in-out infinite; }
        .lz-slide-up { animation: lz-slide-up 8s cubic-bezier(.7, 0, .3, 1) infinite; }

        .lz-shine { position: relative; overflow: hidden; isolation: isolate; }
        .lz-shine::before {
            content: '';
            position: absolute;
            inset: 0;
            width: 40%;
            transform: translateX(-150%) skewX(-20deg);
            background: linear-gradient(90deg, transparent, rgb(255 255 255 / .35), transparent);
            z-index: -1;
        }
        .lz-shine:hover::before { animation: lz-shine 1s ease forwards; }

        /* ---------- Animated gradient border ---------- */
        @property --lz-angle {
            syntax: '<angle>';
            initial-value: 0deg;
            inherits: false;
        }
        .lz-border-glow { position: relative; isolation: isolate; }
        .lz-border-glow::before {
            content: '';
            position: absolute;
            inset: -1px;
            border-radius: inherit;
            padding: 1px;
            background: conic-gradient(from var(--lz-angle), transparent 0%, var(--lz-glow, #45B39D) 10%, transparent 22%, transparent 50%, var(--lz-glow-2, #F1948A) 60%, transparent 72%);
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            animation: lz-spin-border 6s linear infinite;
            opacity: .9;
            pointer-events: none;
            z-index: 1;
        }

        /* ---------- Mouse spotlight cards ---------- */
        .lz-spotlight { position: relative; isolation: isolate; }
        .lz-spotlight::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            opacity: 0;
            transition: opacity .4s ease;
            background: radial-gradient(520px circle at var(--x, 50%) var(--y, 50%), var(--lz-spot, rgb(69 179 157 / .14)), transparent 45%);
            z-index: -1;
        }
        .lz-spotlight:hover::after { opacity: 1; }

        /* ---------- Scroll reveal ---------- */
        .lz-reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity .8s cubic-bezier(.16, 1, .3, 1), transform .8s cubic-bezier(.16, 1, .3, 1);
            transition-delay: var(--d, 0ms);
        }
        .lz-reveal.is-visible { opacity: 1; transform: none; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .001ms !important; animation-iteration-count: 1 !important; transition-duration: .001ms !important; }
            .lz-reveal { opacity: 1; transform: none; }
        }
    </style>
</head>

<body class="bg-white text-gray-900 dark:bg-gray-950 dark:text-gray-100 selection:bg-primary-500/30 overflow-x-hidden">

{{ $slot }}

@filamentScripts
@stack('scripts')

<script>
    document.addEventListener('pointermove', (event) => {
        const card = event.target.closest?.('.lz-spotlight')

        if (! card) {
            return
        }

        const rect = card.getBoundingClientRect()
        card.style.setProperty('--x', `${event.clientX - rect.left}px`)
        card.style.setProperty('--y', `${event.clientY - rect.top}px`)
    }, { passive: true })

    const lzRevealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible')
                lzRevealObserver.unobserve(entry.target)
            }
        })
    }, { threshold: .12, rootMargin: '0px 0px -40px 0px' })

    const lzObserveReveals = () => document.querySelectorAll('.lz-reveal:not(.is-visible)').forEach((el) => lzRevealObserver.observe(el))

    document.addEventListener('DOMContentLoaded', lzObserveReveals)
    document.addEventListener('livewire:navigated', lzObserveReveals)
</script>

<script defer src="https://run.larazeus.com/init.js" data-website-id="f6ce3271-8bf4-4b41-bea5-07d10f9ac5c9"></script>
</body>
</html>
