<?php

namespace App\Livewire;

use App\Enums\Ecosystem;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.landing')]
class Land extends Component
{
    /**
     * @return array<int, array{
     *     ecosystem: Ecosystem,
     *     status: string,
     *     available: bool,
     *     subheading: string,
     *     paragraphs: array<int, string>,
     *     install: string,
     *     highlights: array<int, string>,
     * }>
     */
    public function ecosystems(): array
    {
        return [
            [
                'ecosystem' => Ecosystem::Php,
                'status' => 'Available Now',
                'available' => true,
                'subheading' => 'FilamentPHP plugins, business kits, and TALL stack components',
                'paragraphs' => [
                    'Our flagship ecosystem on Packagist provides a complete suite of Laravel and FilamentPHP packages. Build no-code forms and surveys with Bolt & Bolt Pro, launch a blog and CMS with Sky, manage customer support tickets with Thunder, handle bookings with Athena, and scale multilingual apps with Translatable Pro.',
                    'Alongside full business applications, we maintain focused developer tools and UI fields—such as Wind, Dynamic Dashboard, Hades, Activity Timeline, Echoo, Popover, and Matrix Choice—all crafted with clean conventions, event hooks, and seamless Filament integration.',
                ],
                'install' => 'composer require lara-zeus/bolt',
                'highlights' => ['Filament v5 ready', 'Laravel 12', 'RTL-ready', 'Event hooks'],
            ],
            [
                'ecosystem' => Ecosystem::Rust,
                'status' => 'Planned',
                'available' => false,
                'subheading' => 'High-performance crates for modern web & CLI tooling',
                'paragraphs' => [
                    'We are planning to expand LaraZeus into the Rust ecosystem on Crates.io, bringing our focus on pragmatic developer ergonomics to systems and backend programming. While our current packages are exclusively for FilamentPHP, Rust is a key part of our multi-language roadmap.',
                    'Upcoming Rust crates will focus on fast, type-safe building blocks, developer utilities, and companion services that pair naturally with modern web backends—combining zero-cost abstractions with the same straightforward configuration our PHP users rely on.',
                ],
                'install' => 'cargo add zeus-*',
                'highlights' => ['Type-safe', 'Zero-cost abstractions', 'CLI tooling'],
            ],
            [
                'ecosystem' => Ecosystem::Go,
                'status' => 'Planned',
                'available' => false,
                'subheading' => 'Lightweight, idiomatic modules for scalable services',
                'paragraphs' => [
                    'Go is also on our roadmap as we prepare to publish reusable modules on pkg.go.dev. At the moment, LaraZeus only ships packages for FilamentPHP, but we are designing future Go libraries that embrace simplicity, concurrency, and clean standard-library conventions.',
                    'Our planned Go packages will target practical backend workflows, API utilities, and service integrations—giving Go teams dependable, minimal-dependency building blocks without unnecessary boilerplate.',
                ],
                'install' => 'go get github.com/lara-zeus/*',
                'highlights' => ['Concurrency-first', 'Minimal deps', 'Std-lib idioms'],
            ],
        ];
    }

    /**
     * @return array<int, array{
     *     name: string,
     *     slug: string,
     *     tagline: string,
     *     description: string,
     *     icon: string,
     *     tier: string,
     * }>
     */
    public function flagshipPackages(): array
    {
        return [
            [
                'name' => 'Bolt',
                'slug' => 'bolt',
                'tagline' => 'No-code forms & surveys',
                'description' => 'Let your users build dynamic forms, surveys, and questionnaires with conditional logic, extensions, and a beautiful frontend — Bolt Pro adds even more power.',
                'icon' => 'tabler-forms',
                'tier' => 'Free + Pro',
            ],
            [
                'name' => 'Translatable Pro',
                'slug' => 'translatable-pro',
                'tagline' => 'Scale multilingual apps',
                'description' => 'Translate models, fields, and content across every locale with a workflow your editors will love.',
                'icon' => 'tabler-language',
                'tier' => 'Premium',
            ],
            [
                'name' => 'Sky',
                'slug' => 'sky',
                'tagline' => 'Blog & CMS',
                'description' => 'Posts, pages, tags, FAQs, and libraries — a complete CMS in minutes.',
                'icon' => 'tabler-news',
                'tier' => 'Free',
            ],
            [
                'name' => 'Thunder',
                'slug' => 'thunder',
                'tagline' => 'Customer support tickets',
                'description' => 'Offices, tickets, and replies — a help desk that lives inside your panel.',
                'icon' => 'tabler-ticket',
                'tier' => 'Premium',
            ],
            [
                'name' => 'Athena',
                'slug' => 'athena',
                'tagline' => 'Bookings & appointments',
                'description' => 'Services, schedules, and reservations with a frontend booking flow.',
                'icon' => 'tabler-calendar-event',
                'tier' => 'Premium',
            ],
        ];
    }

    /**
     * @return array<int, array{name: string, slug: string, icon: string, description: string}>
     */
    public function developerTools(): array
    {
        return [
            ['name' => 'Wind', 'slug' => 'wind', 'icon' => 'tabler-wind', 'description' => 'Contact forms & inbox'],
            ['name' => 'Dynamic Dashboard', 'slug' => 'dynamic-dashboard', 'icon' => 'tabler-layout-dashboard', 'description' => 'Widget-driven landing pages'],
            ['name' => 'Hades', 'slug' => 'hades', 'icon' => 'tabler-device-floppy', 'description' => 'Save forms as drafts'],
            ['name' => 'Activity Timeline', 'slug' => 'activity-timeline', 'icon' => 'tabler-timeline', 'description' => 'Timelines & activity logs'],
            ['name' => 'Echoo', 'slug' => 'echoo', 'icon' => 'tabler-microphone', 'description' => 'Record audio in forms'],
            ['name' => 'Popover', 'slug' => 'popover', 'icon' => 'tabler-click', 'description' => 'Popovers for tables'],
            ['name' => 'Matrix Choice', 'slug' => 'matrix-choice', 'icon' => 'tabler-layout-grid', 'description' => 'Multiple-choice grid field'],
        ];
    }

    /**
     * @return array<int, array{title: string, description: string, icon: string}>
     */
    public function features(): array
    {
        return [
            ['title' => 'Production-ready', 'description' => 'Battle-tested packages powering real Laravel & Filament apps — ship on day one, not day thirty.', 'icon' => 'tabler-rocket'],
            ['title' => 'Deeply customizable', 'description' => 'Override models, views, resources, and configs. Every package bends to your app, never the other way around.', 'icon' => 'tabler-adjustments'],
            ['title' => 'RTL & multilingual', 'description' => 'Right-to-left layouts and translations are first-class citizens, not an afterthought.', 'icon' => 'tabler-text-direction-rtl'],
            ['title' => 'Event hooks everywhere', 'description' => 'Hook into every lifecycle moment to trigger workflows, notifications, and integrations.', 'icon' => 'tabler-webhook'],
            ['title' => 'Seamless Filament integration', 'description' => 'Register a plugin, and you are done. Native look & feel across every panel.', 'icon' => 'tabler-plug'],
            ['title' => 'Clean conventions', 'description' => 'Readable, idiomatic code you can trust — whether it is PHP today or Rust & Go tomorrow.', 'icon' => 'tabler-code'],
        ];
    }

    /**
     * @return array<int, array{value: int, suffix: string, label: string}>
     */
    public function stats(): array
    {
        return [
            ['value' => 15, 'suffix' => '+', 'label' => 'Packages & plugins'],
            ['value' => 3, 'suffix' => '', 'label' => 'Language ecosystems'],
            ['value' => 100, 'suffix' => '%', 'label' => 'RTL & i18n ready'],
            ['value' => 1, 'suffix' => '', 'label' => 'Command to install'],
        ];
    }

    public function render(): View
    {
        return view('livewire.land', [
            'ecosystems' => $this->ecosystems(),
            'flagshipPackages' => $this->flagshipPackages(),
            'developerTools' => $this->developerTools(),
            'features' => $this->features(),
            'stats' => $this->stats(),
        ]);
    }
}
