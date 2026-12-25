<?php

use App\Policies\IrisDemoPolicy;
use LaraZeus\Iris\Enums\LanguageStatus;
use LaraZeus\Iris\Enums\TextDirection;
use LaraZeus\Iris\Filament\Resources\LanguageLines\LanguageLineResource;
use LaraZeus\Iris\Filament\Resources\Languages\LanguageResource;
use LaraZeus\Iris\Filament\Resources\TextVersions\TextVersionResource;
use LaraZeus\Iris\Models\Language;
use LaraZeus\Iris\Models\LanguageLine;
use LaraZeus\Iris\Models\TextVersion;

return [

    /*
    |--------------------------------------------------------------------------
    | Models
    |--------------------------------------------------------------------------
    | Replace a record class here. Every caller (resources, loader, sync, jobs,
    | API, policies) resolves the class through IrisPlugin::getModel(),
    | so a swapped class gets the same behaviour everywhere. The fluent
    | `->models()` setter on the plugin is not supported: swap through config.
    */
    'models' => [
        'LanguageLine' => LanguageLine::class,
        'Language' => Language::class,
        'TextVersion' => TextVersion::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Enums
    |--------------------------------------------------------------------------
    | Replace an enum here. Read through IrisPlugin::getEnum() in every
    | context. The fluent `->enums()` setter is not supported.
    */
    'enums' => [
        'LanguageStatus' => LanguageStatus::class,
        'TextDirection' => TextDirection::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Resources
    |--------------------------------------------------------------------------
    | Replace a Filament resource here, or with the plugin's `resources()` method.
    */
    'resources' => [
        'LanguageLineResource' => LanguageLineResource::class,
        'LanguageResource' => LanguageResource::class,
        'TextVersionResource' => TextVersionResource::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Tables
    |--------------------------------------------------------------------------
    | Table names. `language_lines` is the table of spatie/laravel-translation-loader,
    | so a host that already runs the loader keeps its rows. Read when the
    | migrations run: set before you publish and migrate.
    */
    'tables' => [
        'language_lines' => 'language_lines',
        'languages' => 'zeus_languages',
        'locale_translations_versions' => 'zeus_locale_translations_versions',
    ],

    /*
    |--------------------------------------------------------------------------
    | Policies
    |--------------------------------------------------------------------------
    | Map a record class (or its short key, e.g. `LanguageLine`) to a policy class.
    | A policy set here always wins. Without one, a policy that the host has
    | registered is kept; without that, the plugin's default policy denies
    | every ability.
    */
    'policies' => [
        'LanguageLine' => IrisDemoPolicy::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Languages
    |--------------------------------------------------------------------------
    | source: 'database' (default), 'translatable-pro', or an array of locales.
    |         See the Configuration docs for full details on each option.
    |
    | Examples:
    |   'source' => 'database',
    |   'source' => 'translatable-pro', // if you have the package installed
    |   'source' => config('app.locales'),
    |   'source' => ['en', 'ar'],
    |   'source' => ['en' => 'English', 'ar' => 'Arabic'],
    |
    | rtl:    Codes that read right-to-left for 'translatable-pro' and array sources.
    */
    'languages' => [
        'source' => config('app.locales'),
        'rtl' => ['ar', 'he', 'fa', 'ur'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Edit key and group
    |--------------------------------------------------------------------------
    | When true, the edit form lets an admin change the group and the key of a
    | text. A renamed text is marked panel-owned: synchronize never deletes it.
    */
    'edit_key_and_group' => false,

    /*
    |--------------------------------------------------------------------------
    | Features
    |--------------------------------------------------------------------------
    | Switches for the panel surface. A fluent call on the plugin
    | (`quickTranslate()`, `localeSwitcher()`) wins over these values.
    */
    'features' => [
        'languages' => true,
        'quick_translate' => true,
        'locale_switcher' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Locale
    |--------------------------------------------------------------------------
    | session_key:             the session key shared with Translatable Pro.
    | register_web_middleware: add SetLocale to the `web` middleware group.
    */
    'locale' => [
        'session_key' => 'current_locale',
        'register_web_middleware' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Versions
    |--------------------------------------------------------------------------
    | enabled:             one switch for the versions page, the generation jobs
    |                      and the client endpoints.
    | group_prefix:        groups `Frontend` and `Frontend/...` are published.
    | generation_lock_ttl: seconds a generation lock lives (needs a shared cache store).
    | file_max_age:        Cache-Control max-age of a version file, in seconds.
    */
    'versions' => [
        'enabled' => true,
        'group_prefix' => 'Frontend',
        'generation_lock_ttl' => 900,
        'file_max_age' => 31536000,
    ],

    /*
    |--------------------------------------------------------------------------
    | Limits
    |--------------------------------------------------------------------------
    | ai_bulk_max:     most texts one bulk AI request may carry.
    | import_max_rows: most rows one CSV import may carry.
    */
    'limits' => [
        'ai_bulk_max' => 500,
        'import_max_rows' => 5000,
    ],

    /*
    |--------------------------------------------------------------------------
    | Client API
    |--------------------------------------------------------------------------
    | Prefix and middleware of the four public endpoints. Add your own access
    | middleware here to protect them.
    */
    'api' => [
        'prefix' => 'api',
        'middleware' => ['api'],
    ],

    /*
    |--------------------------------------------------------------------------
    | AI translation
    |--------------------------------------------------------------------------
    | The provider key is set by the host in its own .env / config/ai.php. This
    | package never ships a key.
    */
    'ai_provider' => 'gemini',
    'ai_model' => 'gemini-3.5-flash',
    'ai_agent_notes' => null,
    'ai_batch_size' => 20,
    'queue' => null,

    /*
    |--------------------------------------------------------------------------
    | Navigation
    |--------------------------------------------------------------------------
    | The group label is set with the plugin's `navigationGroupLabel()`.
    */
    'navigation' => [
        'icons' => [
            'texts' => 'heroicon-o-language',
            'languages' => 'heroicon-o-flag',
            'versions' => 'heroicon-o-tag',
            'quick_translate' => 'heroicon-o-bolt',
        ],
    ],
];
