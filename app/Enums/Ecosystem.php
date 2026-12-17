<?php

namespace App\Enums;

use App\Models\Package;
use App\Services\Ecosystem\CratesIoDriver;
use App\Services\Ecosystem\GoPkgDriver;
use App\Services\Ecosystem\PackageRegistryDriver;
use App\Services\Ecosystem\PackagistDriver;
use BackedEnum;
use Filament\Support\Colors\Color;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum Ecosystem: string implements HasColor, HasIcon, HasLabel
{
    case Php = 'php';
    case Rust = 'rust';
    case Go = 'go';

    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::Php => Color::Indigo,
            self::Rust => 'warning',
            self::Go => 'info',
        };
    }

    public function getIcon(): string | BackedEnum | Htmlable | null
    {
        return match ($this) {
            self::Php => 'tabler-brand-php',
            self::Rust => 'tabler-brand-rust',
            self::Go => 'tabler-brand-golang',
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Php => 'PHP',
            self::Rust => 'Rust',
            self::Go => 'Go',
        };
    }

    public function fullLabel(): string
    {
        return match ($this) {
            self::Php => 'PHP / Laravel',
            self::Rust => 'Rust',
            self::Go => 'Go',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Php => '#6366f1',
            self::Rust => '#f59e0b',
            self::Go => '#06b6d4',
        };
    }

    public function tailwindColor(): string
    {
        return match ($this) {
            self::Php => 'indigo',
            self::Rust => 'amber',
            self::Go => 'cyan',
        };
    }

    public function installCommand(Package $package): string
    {
        return match ($this) {
            self::Php => "composer require lara-zeus/{$package->slug}",
            self::Rust => "cargo add {$package->slug}",
            self::Go => "go get github.com/lara-zeus/{$package->slug}",
        };
    }

    public function registryName(): string
    {
        return match ($this) {
            self::Php => 'Packagist',
            self::Rust => 'Crates.io',
            self::Go => 'pkg.go.dev',
        };
    }

    public function registryUrl(Package $package): string
    {
        return match ($this) {
            self::Php => "https://packagist.org/packages/lara-zeus/{$package->slug}",
            self::Rust => "https://crates.io/crates/{$package->slug}",
            self::Go => "https://pkg.go.dev/github.com/lara-zeus/{$package->slug}",
        };
    }

    /**
     * @return array<string, string>
     */
    public function frameworkLabels(): array
    {
        return match ($this) {
            self::Php => [
                'filament' => 'Filament',
                'laravel' => 'Laravel',
            ],
            self::Rust => [
                'rust' => 'Rust',
                'filament' => 'Filament',
            ],
            self::Go => [
                'go' => 'Go',
                'filament' => 'Filament',
            ],
        };
    }

    public function driver(): PackageRegistryDriver
    {
        return match ($this) {
            self::Php => new PackagistDriver,
            self::Rust => new CratesIoDriver,
            self::Go => new GoPkgDriver,
        };
    }
}
