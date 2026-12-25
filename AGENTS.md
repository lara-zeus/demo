<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.5. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain — don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.

=== laravel/v13 rules ===

# Laravel 13

- Use `search-docs` for version-specific Laravel documentation and code examples before changes that depend on Laravel APIs or behavior.
- This project uses the streamlined Laravel 11+ structure: register middleware, exceptions, and routing in `bootstrap/app.php` and service providers in `bootstrap/providers.php`. There is no `app/Http/Kernel.php` or `app/Console/Kernel.php`, and commands in `app/Console/Commands/` auto-register.

## Database

- When modifying a column, the migration must include all of the attributes that were previously defined on the column. Otherwise, they will be dropped and lost.

- Laravel allows limiting eagerly loaded records natively, without external packages: `$query->latest()->limit(10);`.

### Models

- Casts can and likely should be set in a `casts()` method on a model rather than the `$casts` property. Follow existing conventions from other models.

=== livewire/core rules ===

# Livewire

- Livewire allows you to build dynamic, reactive interfaces in PHP without writing JavaScript.
- You can use Alpine.js for client-side interactions instead of JavaScript frameworks.
- Keep state server-side so the UI reflects it. Validate and authorize in actions as you would in HTTP requests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== lara-zeus/accordion/core rules ===

# Lara Zeus Accordion (`lara-zeus/accordion`)

FilamentPHP v5 schema layout component and standalone Blade component for grouping fields or entries into collapsible accordions.

## Key Classes

- **Form/Schema Components**: `LaraZeus\Accordion\Forms\Accordions` (extends `Filament\Schemas\Components\Tabs`) and `LaraZeus\Accordion\Forms\Accordion` (extends `Filament\Schemas\Components\Tabs\Tab`)
- **Infolist Components**: `LaraZeus\Accordion\Infolists\Accordions` and `LaraZeus\Accordion\Infolists\Accordion`
- **Trait**: `LaraZeus\Accordion\Concerns\CanBeIsolated` (provides `->isolated(bool|Closure $condition = true)`)
- **Service Provider**: `LaraZeus\Accordion\AccordionServiceProvider` (`$name = 'zeus-accordion'`, registers views only)

## Rules & Anti-Patterns

- **No Filament Panel Plugin**: Do not register a panel plugin; use `Accordions` and `Accordion` directly inside Filament Form/Infolist schemas or use the Blade components.
- **1-based `activeAccordion()` index**: `->activeAccordion(int|Closure $activeAccordion)` expects a 1-based position (defaults to `1`), not `0` and not the accordion string ID when using the PHP `Accordions` component.
- **Use `->accordions([...])` with matching `Accordion` namespace**: Pass `LaraZeus\Accordion\Forms\Accordion` inside `Forms\Accordions` and `LaraZeus\Accordion\Infolists\Accordion` inside `Infolists\Accordions` (and use `->schema([...])` on each `Accordion` item).
- **Theme CSS scanning**: Include `./vendor/lara-zeus/accordion/resources/views/**/*.blade.php` in your Tailwind CSS sources so accordion utility classes are compiled.

=== lara-zeus/activity-timeline/core rules ===

# Lara Zeus Activity Timeline (`lara-zeus/activity-timeline`)

FilamentPHP v5 Infolist timeline components and optional `spatie/laravel-activitylog` resource page for rendering chronological activity feeds.

## Key Classes

- **Timeline Container**: `LaraZeus\ActivityTimeline\Components\ActivitySection` (extends `Filament\Infolists\Components\Entry`, uses `HasEmptyState`)
- **Item Entries**: `ActivityTitle`, `ActivityDescription`, `ActivityDate`, `ActivityIcon` under `LaraZeus\ActivityTimeline\Components\*`
- **Enum**: `LaraZeus\ActivityTimeline\Enums\IconAnimation` (`Spin`, `Ping`, `Pulse`, `Bounce`)
- **Resource Page**: `LaraZeus\ActivityTimeline\Pages\ActivityTimelinePage` (uses `HasSetting` and `InteractsWithRecord`, integrates with `spatie/laravel-activitylog`)
- **Service Provider**: `LaraZeus\ActivityTimeline\ActivityTimelineServiceProvider` (`$name = 'activity-timeline'`)

## Rules & Anti-Patterns

- **No Filament Panel Plugin**: Do not register a panel plugin; use `ActivitySection` inside Infolist/Schema components or extend `ActivityTimelinePage` in a Filament Resource.
- **PHP 8.4+ required**: `composer.json` requires `"php": "^8.4"` and `"filament/filament": "^5.0"`.
- **Wrap entries in `ActivitySection`**: `ActivityTitle`, `ActivityDescription`, `ActivityDate`, and `ActivityIcon` must be placed inside `ActivitySection::make('activities')->schema([...])`, where `'activities'` matches the array/collection key on `->state([...])` or a relationship/attribute on `->record($model)`.
- **XSS caution with `->allowHtml()`**: Only call `->allowHtml()` on `ActivityTitle` or `ActivityDescription` when rendering trusted/sanitized HTML.
- **`ActivityTimelinePage` requires `spatie/laravel-activitylog`**: `HasSetting::getActivites()` resolves `config('activitylog.activity_model')`; do not extend `ActivityTimelinePage` unless `spatie/laravel-activitylog` is installed and configured.

=== lara-zeus/athena/core rules ===

## Lara Zeus Athena (`lara-zeus/athena`)

Lara Zeus Athena is a Filament appointments and booking management plugin built on top of `lara-zeus/bolt`, `lara-zeus/quantity`, `lara-zeus/replies`, and `saade/filament-fullcalendar`.

### Key Classes & Components

- Plugin: `LaraZeus\Athena\AthenaPlugin` (ID: `zeus-athena`, methods: `->models([...])`, `->enums([...])`, `->navigationGroupLabel(...)`, `->hideResources([...])`)
- Service provider: `LaraZeus\Athena\AthenaServiceProvider` (`$name = 'zeus-athena'`)
- Bolt extension: `LaraZeus\Athena\Extensions\Athena` (implements `LaraZeus\Bolt\Contracts\Extension`)
- User trait: `LaraZeus\Athena\Models\Concerns\BelongToAthena` (`isServicesManager()`, `athenaUsers()`, `services()`, `getAthenaUserFullNameAttribute()`)
- Filament resources & pages: `LaraZeus\Athena\Filament\Resources\ServiceResource`, `RequestResource`, and `LaraZeus\Athena\Filament\Pages\Calendar` (with `CalendarWidget`)
- Models (`LaraZeus\Athena\Models\*`): `Service`, `Request`, `RequestPeriods`, `TimeLock`
- Enum & Event: `LaraZeus\Athena\Enums\RequestStatus`, `LaraZeus\Athena\Events\AppointmentCreated`
- Livewire components (`LaraZeus\Athena\Livewire\*`): `Services` (`athena.services`), `ShowService`, `BookAppointment` (`athena.book-appointment`), `ListRequests` (`athena.requests`), `ShowRequest` (`athena.show-request`)

### Rules & Anti-Patterns

- Paid/Pro package: requires configuring the Lara Zeus Satis repository (`https://larazeus.com/satis`) and license credentials before running `composer require lara-zeus/athena`.
- Register `SpatieTranslatablePlugin`, `BoltPlugin` (with `LaraZeus\Athena\Extensions\Athena::class` in `->extensions([...])`), `AthenaPlugin::make()`, and `FilamentFullCalendarPlugin::make()` in your Filament panel provider.
- Add `LaraZeus\Athena\Models\Concerns\BelongToAthena` to your `User` model and override `isServicesManager()` so it does not default to `@yourdomain.com`.
- Use `->models([...])` (from `HasModels`) on `AthenaPlugin::make()` to override models (`Service`, `Request`, `RequestPeriods`, `TimeLock`, `User`), not `->skyModels([...])`.

=== lara-zeus/bolt/core rules ===

## Lara Zeus Bolt (`lara-zeus/bolt`)

Lara Zeus Bolt is a Filament v5 dynamic form builder with sections, fields, conditional visibility, collections/data sources, extensions, response management, and frontend Livewire routes.

### Key Classes & Contracts

- Plugin: `LaraZeus\Bolt\BoltPlugin` (ID: `zeus-bolt`)
- Service provider: `LaraZeus\Bolt\BoltServiceProvider` (`$name = 'zeus-bolt'`)
- Facade: `LaraZeus\Bolt\Facades\Bolt` (alias `Bolt`)
- Filament resources (`LaraZeus\Bolt\Filament\Resources\*`): `FormResource`, `CategoryResource`, `CollectionResource`
- Models (`LaraZeus\Bolt\Models\*`): `Form`, `Section`, `Field`, `Response`, `FieldResponse`, `Category`, `Collection`
- User trait: `LaraZeus\Bolt\Models\Concerns\BelongToBolt`
- Livewire components: `bolt.fill-form` (`FillForms`), `bolt.list-forms` (`ListForms`), `bolt.list-entries` (`ListEntries`), `ShowEntry`
- Extensibility: `LaraZeus\Bolt\Fields\FieldsContract`, `LaraZeus\Bolt\DataSources\DataSourceContract`, `LaraZeus\Bolt\Contracts\DataSourceEnum`, `LaraZeus\Bolt\Contracts\Extension`, `LaraZeus\Bolt\Contracts\CustomFormSchema`, `LaraZeus\Bolt\Contracts\CustomSchema`
- Events: `LaraZeus\Bolt\Events\FormMounted`, `LaraZeus\Bolt\Events\FormSent`

### Rules & Anti-Patterns

- Register `SpatieTranslatablePlugin::make()->defaultLocales([...])` alongside `BoltPlugin::make()` in your Filament panel.
- Add `LaraZeus\Bolt\Models\Concerns\BelongToBolt` to your `User` model when customizing the user display attribute (`getBoltUserFullNameAttribute()`).
- Outside `local`, `Bolt::availableFields()` and `Bolt::availableDataSource()` cache results in `bolt.fields` and `bolt.dataSources` for 1 month; clear cache after changing `zeus-bolt.coreFields` or adding fields/data sources.
- Never allow raw unescaped HTML in custom `FieldsContract::getResponse()` implementations; escape with `e()` or sanitize via `str(...)->sanitizeHtml()`.

=== lara-zeus/bolt-pro/core rules ===

## Lara Zeus Bolt Pro (`lara-zeus/bolt-pro`)

Lara Zeus Bolt Pro extends `lara-zeus/bolt` with pro form fields, form presets, grading, form sharing/embedding, prefilled links, response charts/reports, and API service endpoints.

### Key Classes & Components

- Service provider: `LaraZeus\BoltPro\BoltProServiceProvider` (`$name = 'zeus-bolt-pro'`; no separate Filament `Plugin` class — integrates automatically with `LaraZeus\Bolt\BoltPlugin`)
- Facades: `LaraZeus\BoltPro\Facades\BoltPro` (`availablePresets()`), `LaraZeus\BoltPro\Facades\GradeOptions`
- Pro Fields (`LaraZeus\BoltPro\Fields\*`): `AdvanceDate`, `Alert`, `IconPicker`, `ImagePicker`, `Location`, `MatrixGrid`, `Phone`, `Quantity`, `Rating`, `Repeater`, `SignPad`, `Slider`, `Tac`, `Timezone`
- Grading extension: `LaraZeus\BoltPro\Extensions\Grades` (implements `LaraZeus\Bolt\Contracts\Extension`)
- Presets: `LaraZeus\BoltPro\Preset` (abstract), `LaraZeus\BoltPro\Contracts\Preset`, `LaraZeus\BoltPro\Presets\ContactPresets`, `TicketPresets`, command `make:zeus-preset`
- Livewire & Filament pages (`LaraZeus\BoltPro\Livewire\*`): `Preset`, `PreviewForms`, `EmbedForm`, `PrefilledForm`, `ShareForm`, `Grading`, `ReportResponses`, `ListForms`
- Widgets & API: `LaraZeus\BoltPro\Widgets\ResponsesCharts`, `ResponsesPerCollection`, `LaraZeus\BoltPro\Resources\FormResource\Api\FormApiService`

### Rules & Anti-Patterns

- Paid/Pro package: requires configuring the Lara Zeus Satis repository (`https://larazeus.com/satis`) and license credentials before running `composer require lara-zeus/bolt-pro`.
- Do NOT look for or register a `BoltProPlugin` class — Bolt Pro has no separate `Plugin` class; register `LaraZeus\Bolt\BoltPlugin::make()` in your panel provider.
- Custom presets must extend `LaraZeus\BoltPro\Preset` (or implement `LaraZeus\BoltPro\Contracts\Preset`) and live under `App\Zeus\Presets` (generated via `php artisan make:zeus-preset`).
- To use the Grading extension, pass `LaraZeus\BoltPro\Extensions\Grades::class` to `BoltPlugin::make()->extensions([...])`.

=== lara-zeus/boredom/core rules ===

# Lara Zeus Boredom (`lara-zeus/boredom`)

FilamentPHP v5 Boring Avatars integration providing a panel avatar provider, configurable plugin, URL generator, and Eloquent user trait.

## Key Classes

- **Panel Plugin**: `LaraZeus\Boredom\BoringAvatarPlugin` (ID: `'zeus-boredom'`, configures `variant()`, `size()`, `colors()`, `square()`, `url()`)
- **Avatar Provider**: `LaraZeus\Boredom\BoringAvatarsProvider` (implements `Filament\AvatarProviders\Contracts\AvatarProvider`)
- **URL Builder**: `LaraZeus\Boredom\BoringAvatar` (`BoringAvatar::get(...)`)
- **Model Trait**: `LaraZeus\Boredom\Concerns\HasBoringAvatar` (adds `getFilamentAvatarUrl()`, `avatarName()`, `avatarUrl()` attributes)
- **Enum**: `LaraZeus\Boredom\Enums\Variants` (`MARBLE`, `BEAM`, `PIXEL`, `SUNSET`, `RING`, `BAUHAUS`)
- **Service Provider**: `LaraZeus\Boredom\BoredomServiceProvider` (`$name = 'zeus-boredom'`)

## Rules & Anti-Patterns

- **Register `BoringAvatarPlugin` and set `->url(...)`**: `BoringAvatar::get()` reads settings from `BoringAvatarPlugin::get()` and prefixes the path with `getUrl()`; omitting the plugin registration or `->url('https://...')` breaks avatar URL generation.
- **Set `->defaultAvatarProvider(BoringAvatarsProvider::class)`**: Registering the plugin alone does not replace Filament's default avatar provider; set `->defaultAvatarProvider(BoringAvatarsProvider::class)` on the `Panel` (or use `HasBoringAvatar` on the User model).
- **Email vs Name seed**: `BoringAvatarsProvider` passes `$record->email` to `BoringAvatar::get()`, while `HasBoringAvatar` uses `$this->avatar_name` (defaults to `$this->name`). Override `avatarName(): Attribute` on the model if you want a custom seed.

=== lara-zeus/chaos/core rules ===

## Lara Zeus Chaos (`lara-zeus/chaos`)

Lara Zeus Chaos provides standardized Filament v5 Resource, Page, Form, Infolist, Table, and Eloquent model audit conventions (`created_by`, `updated_by`, `SoftDeletes`, popover user cards, and locale-based labels).

### Key Classes & Macros

- Service provider: `LaraZeus\Chaos\ChaosServiceProvider` (config: `config/zeus-chaos.php`, tag: `zeus-chaos-translations`)
- Blueprint macros: `$table->actionBy()` (adds nullable `created_by` and `updated_by` string columns) and `$table->dropActionBy()`
- Model trait: `LaraZeus\Chaos\Concerns\ChaosModel` (populates `created_by`/`updated_by`, defines `createdBy()`, `updatedBy()`, `isUsingActionBy()`, `isUsingSoftDelete()`)
- Resource base & helpers:
  - `LaraZeus\Chaos\Filament\ChaosResource`
  - `LaraZeus\Chaos\Filament\ChaosResource\ChaosForms::make(Schema $form, array $schema, array $sideSections = [])`
  - `LaraZeus\Chaos\Filament\ChaosResource\ChaosInfos::make(Schema $schema, array $enries, array $sideSection = [])`
  - `LaraZeus\Chaos\Filament\ChaosResource\ChaosTables::make(string $resource, Table $table, array $columns, array $actions = [], ?array $bulkActions = [], array $filters = [])`
- Page base classes (`LaraZeus\Chaos\Filament\ChaosResource\Pages\*`): `ChaosListRecords`, `ChaosCreateRecord`, `ChaosEditRecord`, `ChaosViewRecord`
- Form/Table components (`LaraZeus\Chaos\Forms\Components\*`): `MultiLang`, `UserCardColumn`

### Rules & Anti-Patterns

- Always pass named arguments to `ChaosForms::make()`, `ChaosInfos::make()` (note parameter spelling `enries:` and `sideSection:`), and `ChaosTables::make()`.
- Do not manually add `id`, `created_at`, `updated_at`, `created_by`, `updated_by`, `deleted_at`, `TrashedFilter`, or standard View/Edit/Delete/Restore/ForceDelete actions when using `ChaosTables::make()` — it injects them automatically.
- Do not override `getModelLabel()` or `getPluralModelLabel()` on `ChaosResource` subclasses when `zeus-chaos.use_locale` is `true`; provide `titleSingle` and `title` in the matching lang file instead.
- Use `LaraZeus\Chaos\Concerns\ChaosModel` (trait), not a non-existent `Models\ChaosModel` class.

=== lara-zeus/core/core rules ===

## Lara Zeus Core (`lara-zeus/core`)

Lara Zeus Core is the shared foundation package for Lara Zeus plugins (`bolt`, `sky`, `wind`, `dynamic-dashboard`, etc.), providing the base `zeus` configuration, frontend layout component (`zeus::components.app`), shared CSS/JS Filament assets, theme path resolution, and the `@zeus` Blade directive.

### Key Classes & Assets

- Service provider: `LaraZeus\Core\CoreServiceProvider` (package name: `zeus`)
- Theme helper: `LaraZeus\Core\CoreServiceProvider::setThemePath(string $path)` — resolves views from `resources/views/vendor/zeus/themes/{theme}/{path}`, falling back to `zeus::themes.zeus.{path}`, and binds `{path}Theme` into the container/views.
- Config file: `config/zeus.php` (`theme`, `layout`, `site_title`, `site_description`, `site_color`, `header_menu`)
- Registered Filament assets (`lara-zeus`): `filament-lara-zeus` CSS and JS.

### Rules & Anti-Patterns

- Do not hardcode theme view paths when integrating with Zeus packages; rely on `CoreServiceProvider::setThemePath()` and `app('{package}Theme')`.
- Publish `zeus-views` or `zeus-config` instead of editing files inside `vendor/lara-zeus/core`.
- Do not register a Filament `Plugin` class for `lara-zeus/core` — it has no `Plugin` class and auto-discovers via `CoreServiceProvider`.

=== lara-zeus/delia/core rules ===

# Lara Zeus Delia (`lara-zeus/delia`)

Bookmark manager plugin for FilamentPHP panels with topbar dropdown, table toolbar toggle, page header action, and a user-scoped `BookmarkResource`.

## Key Classes

- **Panel Plugin**: `LaraZeus\Delia\DeliaPlugin` (ID: `'zeus-delia'`, uses `HasModels`, `CanHideResources`, `HasNavigationGroupLabel`)
- **Service**: `LaraZeus\Delia\Delia` (`exist()`, `toggle()`, `add()`, `remove()`)
- **Header Action**: `LaraZeus\Delia\Filament\Actions\BookmarkHeaderAction` (extends `Filament\Actions\Action`, default name `'bookmark'`)
- **Resource & Model**: `LaraZeus\Delia\Filament\Resources\BookmarkResource`, `LaraZeus\Delia\Models\Bookmark`
- **Livewire Component**: `delia-bookmarks` (`LaraZeus\Delia\Livewire\BookmarkComponent`)
- **Service Provider**: `LaraZeus\Delia\DeliaServiceProvider` (`$name = 'zeus-delia'`, registers `delia:install`)

## Rules & Anti-Patterns

- **Publish & migrate before booting the panel**: `DeliaPlugin` registers render hooks (`TOPBAR_END` and `TOOLBAR_TOGGLE_COLUMN_TRIGGER_AFTER`) that query `Bookmark` on render; run `php artisan delia:install` (or publish `zeus-delia-migrations` + `zeus-delia-config` and migrate) first.
- **Use `->models([...])`, not `->deliaModels([...])`**: `DeliaPlugin` inherits `models(array $models)` from `HasModels` (with keys `'User'` and `'Bookmark'`); `deliaModels()` does not exist.
- **Authenticated user required**: `Delia`, `Bookmark::scopeUser()`, and `topbar.blade.php` access `auth()->user()->id` directly.
- **Set `table-prefix` before migrating**: Both `create_bookmarks_table` and `Bookmark::getTable()` read `config('zeus-delia.table-prefix')` (default `'delia_'`).

=== lara-zeus/dynamic-dashboard/core rules ===

## Lara Zeus Dynamic Dashboard (`lara-zeus/dynamic-dashboard`)

Lara Zeus Dynamic Dashboard lets admins and users build customizable multi-column widget layouts for Filament dashboards and frontend landing pages.

### Key Classes & Contracts

- Plugin: `LaraZeus\DynamicDashboard\DynamicDashboardPlugin` (ID: `zeus-dynamic-dashboard`)
- Service provider: `LaraZeus\DynamicDashboard\DynamicDashboardServiceProvider` (`$name = 'zeus-dynamic-dashboard'`)
- Facade: `LaraZeus\DynamicDashboard\Facades\DynamicDashboard` (alias `DynamicDashboard`)
- Filament Resource & Model: `LaraZeus\DynamicDashboard\Filament\Resources\LayoutResource`, `LaraZeus\DynamicDashboard\Models\Layout`, `LaraZeus\DynamicDashboard\Enums\Columns`
- Filament Pages: `LaraZeus\DynamicDashboard\Filament\Pages\DynamicDashboard` (extends `Dashboard`), `LaraZeus\DynamicDashboard\Filament\Pages\DynamicDashboardPage` (extends `Page`), trait `LaraZeus\DynamicDashboard\Filament\Pages\Concerns\Dash`
- Livewire frontend component: `LaraZeus\DynamicDashboard\Livewire\Layouts` (registered as `landing`, route `landing-page`)
- Widget contract & trait: `LaraZeus\DynamicDashboard\Contracts\Widget`, `LaraZeus\DynamicDashboard\Concerns\InteractWithWidgets`

### Rules & Anti-Patterns

- Custom widgets must implement `LaraZeus\DynamicDashboard\Contracts\Widget` (not a `Widgets\Widget` namespace) and typically use `LaraZeus\DynamicDashboard\Concerns\InteractWithWidgets`.
- Place app custom widgets in `App\Zeus\Widgets` (or scaffold via `php artisan make:zeus-widget {name}`) so `DynamicDashboard::available()` discovers them automatically.
- On `DynamicDashboardPlugin::make()`, use `->setDefaultLayout('...')` and `->hideResources([LayoutResource::class])` (there is no `->defaultLayout()` or `->hideLayoutResource()` method on the plugin class).

=== lara-zeus/echoo/core rules ===

# Lara Zeus Echoo (`lara-zeus/echoo`)

FilamentPHP v5 browser audio recorder form field, infolist audio player entry, and table column playback component.

## Key Classes

- **Form Field**: `LaraZeus\Echoo\Forms\Components\Echoo` (extends `Filament\Forms\Components\Field`, default directory `'recordings'`)
- **Infolist Entry**: `LaraZeus\Echoo\Infolists\Components\EchooEntry` (extends `Filament\Infolists\Components\Entry`)
- **Table Column**: `LaraZeus\Echoo\Tables\Columns\EchooColumn` (extends `Filament\Tables\Columns\Column`, non-sortable/non-searchable, click disabled)
- **Trait**: `LaraZeus\Echoo\Concerns\HasAudioConfiguration` (`disk()`, `visibility()`, `getAudioUrl()`)
- **Service Provider**: `LaraZeus\Echoo\EchooServiceProvider` (`$name = 'zeus-echoo'`, registers views and translations)

## Rules & Anti-Patterns

- **No Filament Panel Plugin**: Do not register a panel plugin; use `Echoo`, `EchooEntry`, and `EchooColumn` directly in schemas and tables.
- **Match `->disk(...)` across Form, Infolist, and Table**: All three components default `disk` to `'public'`. If you store recordings on another disk (e.g. `'s3'` or `'voices'`), set the same `->disk(...)` on `EchooEntry` and `EchooColumn` too.
- **Automatic visibility & signed URLs**: When `visibility()` is omitted, `'public'` disk defaults to `'public'` visibility while any other disk defaults to `'private'` and generates temporary signed URLs (falling back to `url()` if the driver does not support `temporaryUrl()`).
- **Previous file cleanup**: `Echoo` automatically deletes the original stored file when cleared or replaced; customize or disable with `->deleteUploadedFileUsing(fn (string $file) => ...)`.

=== lara-zeus/filament-locationpickr-field/core rules ===

# Lara Zeus LocationPickr Field (`lara-zeus/filament-locationpickr-field`)

Google Maps location picker form field and read-only infolist map entry for FilamentPHP v5.

## Key Classes

- **Form Field**: `LaraZeus\FilamentLocationPickrField\Forms\Components\LocationPickr` (extends `Filament\Forms\Components\Field`)
- **Infolist Entry**: `LaraZeus\FilamentLocationPickrField\Infolists\Components\LocationPickr` (extends `Filament\Infolists\Components\Entry`)
- **Service Provider**: `LaraZeus\FilamentLocationPickrField\LocationPickrFieldServiceProvider` (`$name = 'filament-locationpickr-field'`, registers `locationpickr` CSS and `locationpickr-field` / `locationpickr-entry` Alpine components)

## Rules & Anti-Patterns

- **No Filament Panel Plugin**: Do not register a panel plugin; use the Form and Infolist `LocationPickr` components directly.
- **Google Maps API key required**: Set `GMAP_API` in `.env` or `key` in `config/filament-locationpickr-field.php`.
- **Call `->clickable()` explicitly on the Form field**: `Forms\Components\LocationPickr` initializes `$clickable = false` by default (ignoring the config's `default_clickable => true`); call `->clickable()` if users should click the map to move the pin.
- **Coordinate format in `defaultLocation()`**: Pass `['lat' => 41.328, 'lng' => 19.818]` or numeric floats `[41.328, 19.818]` (avoid string coordinates on the Infolist entry).
- **Publish Filament assets**: Run `php artisan filament:assets` if your app publishes Filament assets so the package CSS and Alpine scripts load.

=== lara-zeus/filament-plugin-tools/core rules ===

## Lara Zeus Filament Plugin Tools (`lara-zeus/filament-plugin-tools`)

A utility library providing a base class and reusable configuration traits for building configurable Filament v5 plugins.

### Key Classes & Traits

- Base class: `LaraZeus\FilamentPluginTools\FilamentPluginTools` (provides `getId()`, `static get()`, `boot(Panel $panel)`)
- ServiceProvider: `LaraZeus\FilamentPluginTools\FilamentPluginToolsServiceProvider`
- Traits under `LaraZeus\FilamentPluginTools\Concerns\`:
  - `HasNavigationGroupLabel`, `HasNavigationBadges`, `CanDisableBadges`
  - `HasResources`, `CanHideResources`, `CanDisableResources`, `CanGloballySearch`
  - `HasModels`, `HasEnums`, `HasRouteNamePrefix`, `HasUploads`, `CanStickyActions`

### Rules & Anti-Patterns

- **Do not register as a panel plugin**: This is a developer library for plugin authors; do not call `->plugin(FilamentPluginTools::make())` on a Filament `Panel`.
- **Define `$pluginId` and `EvaluatesClosures`**: `FilamentPluginTools::getId()` reads `$this->pluginId`. Traits that call `$this->evaluate(...)` (`HasNavigationGroupLabel`, `HasNavigationBadges`, `CanDisableBadges`, `CanStickyActions`, `HasRouteNamePrefix`, `HasUploads`) require `Filament\Support\Concerns\EvaluatesClosures` on your plugin class.
- **Declare required default properties**: `HasNavigationGroupLabel` expects `$navigationGroupLabel`, and `CanGloballySearch` expects `$defaultGloballySearchableAttributes` on the plugin class.
- **Use `resolveResource()` inside `register()`**: Call `$this->resolveResource('Key')` inside `Plugin::register(Panel $panel)` instead of `static::getResource('Key')`, because `static::get()` resolves from the active Filament panel during `boot()` / runtime.

=== lara-zeus/hades/core rules ===

## Lara Zeus Hades (`lara-zeus/hades`)

Allows users to save and restore Filament form progress as browser `localStorage` drafts.

### Key Classes & Traits

- Trait: `LaraZeus\Hades\Concerns\UseDraftable`
- ServiceProvider: `LaraZeus\Hades\HadesServiceProvider` (package name: `zeus-hades`)
- No Filament `Plugin` class, config file, or database migrations.

### Rules & Anti-Patterns

- **Do not register as a panel plugin**: There is no `Plugin` class; apply `UseDraftable` directly to Filament page classes (such as `CreateRecord`).
- **Declare `$excludedInputs`**: `UseDraftable::saveDraft()` passes `$this->excludedInputs` to `Arr::except()`, and the trait does not define this property itself. Always declare `public ?array $excludedInputs = [];` (or include sensitive fields like `['password']`) on the page class.
- **Preserve action callbacks when customizing**: If overriding `getFormActions()`, wire `Action::make('saveDraft')->action(fn () => $this->saveDraft())` and `Action::make('restoreDraft')->action(fn () => $this->restoreDraft())`.
- **Client-side storage only**: Drafts are stored in `window.localStorage` keyed by `$this->form->getModel()`; do not expect server-side draft persistence or database tables.

=== lara-zeus/helen/core rules ===

## Lara Zeus Helen (`lara-zeus/helen`)

Lara Zeus Helen is a Filament short URL management, visit analytics, and QR code generator plugin powered by `lara-zeus/qr` and `hisorange/browser-detect`.

### Key Classes & Components

- Plugin: `LaraZeus\Helen\HelenPlugin` (ID: `zeus-helen`, methods: `->baseDomain(...)`, `->prefix(...)`, `->keyLength(...)`, `->models([...])`, `->globallySearchableAttributes([...])`, `->navigationGroupLabel(...)`)
- Service provider: `LaraZeus\Helen\HelenServiceProvider` (`$name = 'zeus-helen'`)
- Filament resource: `LaraZeus\Helen\Filament\Resources\LinksResource`
- Filament action: `LaraZeus\Helen\Actions\ShortUrlAction` (`->distUrl(Closure|string $url)` to create/edit short links & QR codes on any resource record)
- Linkable model trait: `LaraZeus\Helen\Models\Concerns\ShortLinks` (`getLabelKey()`, `getTitle()`)
- Models: `LaraZeus\Helen\Models\Link`, `LaraZeus\Helen\Models\Visit`
- Facade: `LaraZeus\Helen\Facades\Helen` (`Helen::getForm(?string $short)`, `Helen::linkBuilder(string $shortKey)`)

### Rules & Anti-Patterns

- Paid/Pro package: requires configuring the Lara Zeus Satis repository (`https://larazeus.com/satis`) and license credentials before running `composer require lara-zeus/helen`.
- Use `->models(['Link' => ..., 'Visit' => ...])` on `HelenPlugin::make()` (from `HasModels`), **not** `->helenModels([...])` (which does not exist on `HelenPlugin`).
- Always pass `->distUrl(...)` when using `ShortUrlAction::make()`, since `handleLink()` evaluates `$this->getDistUrl()` directly.
- Publish and run `zeus-helen-migrations` (`create_links_table`, `create_visits_table`, `add_model_morphs_to_links_table`) before using `LinksResource` or `ShortUrlAction`.

=== lara-zeus/hera/core rules ===

## Lara Zeus Hera (`lara-zeus/hera`)

Lara Zeus Hera is a Filament SEO scanner reporting plugin built on top of `vormkracht10/laravel-seo-scanner` to display SEO scan runs, failed checks, and page scores.

### Key Classes & Components

- Plugin: `LaraZeus\Hera\HeraPlugin` (ID: `zeus-hera`, extends `FilamentPluginTools`, methods: `->models([...])`, `->navigationGroupLabel(...)`)
- Service provider: `LaraZeus\Hera\HeraServiceProvider` (`$name = 'zeus-hera'`)
- Filament resource: `LaraZeus\Hera\Filament\Resources\SeoScanResource` (with `ListSeoScans`, `ViewSeoScan`, and `ScoresRelationManager`)
- Models (`LaraZeus\Hera\Models\*`): `Scan` (extends `Vormkracht10\Seo\Models\SeoScan`), `Score` (extends `Vormkracht10\Seo\Models\SeoScore`)
- Config: `config/zeus-hera.php` (`models.Scan`, `models.Score`)

### Rules & Anti-Patterns

- Paid/Pro package: requires configuring the Lara Zeus Satis repository (`https://larazeus.com/satis`) and license credentials before running `composer require lara-zeus/hera`.
- Hera has no package migrations of its own; you must publish and run `vormkracht10/laravel-seo-scanner` migrations and configure it before using `SeoScanResource`.
- Use `->models(['Scan' => ..., 'Score' => ...])` on `HeraPlugin::make()` (from `HasModels`), **not** `->heraModels([...])` (which does not exist on `HeraPlugin`).

=== lara-zeus/inline-chart/core rules ===

## Lara Zeus Inline Chart (`lara-zeus/inline-chart`)

Renders lazy-loaded Filament `ChartWidget` sparklines/mini charts inside Filament table columns, scoped to each row's `$record`.

### Key Classes

- Table Column: `LaraZeus\InlineChart\Tables\Columns\InlineChart` (extends `Filament\Tables\Columns\Column`)
- Widget Base Class: `LaraZeus\InlineChart\InlineChartWidget` (extends `Filament\Widgets\ChartWidget`)
- ServiceProvider: `LaraZeus\InlineChart\InlineChartServiceProvider` (package name: `zeus-inline-chart`, loads views)
- No Filament `Plugin` class, config file, or migrations.

### Rules & Anti-Patterns

- **Always call `->chart(MyWidget::class)`**: `InlineChart::getChart()` throws `\Exception('set the chart class first')` if no widget class is provided.
- **Extend `InlineChartWidget`**: Your chart widget should extend `LaraZeus\InlineChart\InlineChartWidget` (which provides `public ?Model $record = null;`, custom external tooltip handling, and clean axis defaults) and implement `getData(): array`.
- **Use `$this->record` defensively**: `$this->record` is `null` by default on `InlineChartWidget` (e.g., before mount or outside table context), so guard with `$this->record?->...`.
- **Match `InlineChartWidget` property types**: `public int $maxWidth = 200`, `protected ?string $maxHeight = '50'`, `protected ?string $heading = 'Chart'` are non-static properties in `src/InlineChartWidget.php`; do not redeclare them as `static`.

=== lara-zeus/installer/core rules ===

## Lara Zeus Filament Installer (`lara-zeus/installer`)

Global CLI installer (forked from Laravel Installer) that scaffolds a fresh Laravel application with Filament panels and an initial admin user pre-installed.

### Key Components

- CLI Binary: `bin/filament`
- Command: `LaraZeus\Installer\NewCommand` (`filament new <name>`)
- Trait: `LaraZeus\Installer\Concerns\FilamentInstaller`
- Not a Laravel runtime package: no `ServiceProvider`, no Filament `Plugin` class, no config, and no migrations.

### Rules & Anti-Patterns

- **Install globally, not per-project**: Install via `composer global require lara-zeus/installer`; do not add it as a runtime dependency to an existing Laravel application or register it in a Filament `Panel`.
- **Do not assume existing-app installation**: `filament new <name>` creates a brand-new project directory (`laravel/laravel` or starter kit) and then runs `composer require filament/filament`, `php artisan filament:install --panels`, and `php artisan make:filament-user`.
- **Change seeded credentials before production**: `FilamentInstaller` creates an initial user with email `admin@<name>.com` and password `password`.

=== lara-zeus/laravel-seo/core rules ===

## Lara Zeus Laravel SEO (`lara-zeus/laravel-seo`)

A lightweight, extensible Laravel SEO meta-tag manager (forked from `archtechx/laravel-seo`) supporting `<title>`, OpenGraph, Twitter cards, canonical URLs, custom extensions, Flipp, and Previewify.

### Key Classes, Helpers & Directives

- Manager: `LaraZeus\SEO\SEOManager` (bound as scoped `'seo'` in `LaraZeus\SEO\SEOServiceProvider`)
- Helper: `seo(string|array|null $key = null)` (`src/helpers.php`)
- Blade Component: `<x-seo::meta />`
- Blade Directive: `@seo(...)` (delegates to `seo()->render(...)`)
- Publishable views tag: `seo-views` (no config file or migrations; no Filament `Plugin` class).

### Rules & Anti-Patterns

- **Always include `<x-seo::meta />` in `<head>`**: Setting values via `seo()` or `@seo` has no HTML output unless `<x-seo::meta />` is rendered in your layout.
- **Remember `'seo'` is scoped per request/Octane lifecycle**: `SEOServiceProvider` uses `$this->app->scoped('seo', SEOManager::class)`. Set global defaults in a service provider's `boot()` or middleware, and per-page tags in controllers/views.
- **Twitter and Favicon extensions are opt-in**: Call `seo()->twitter()` (or set any `twitter.*` key) and `seo()->favicon()` to render their meta/link tags.
- **Do not assume a config file or Artisan command exists**: `SEOServiceProvider` publishes only `seo-views`; Flipp (`services.flipp.key`) and Previewify (`services.previewify.key`) read from `config/services.php`.

=== lara-zeus/list-group/core rules ===

## Lara Zeus List Group (`lara-zeus/list-group`)

Provides Filament Infolist (`ListEntry`) and Table (`ListColumn`) components to render grouped or bulleted lists of linked items with icons, tooltips, and colors via `ListItem`.

### Key Classes

- Infolist Entry: `LaraZeus\ListGroup\Infolists\ListEntry` (extends `Filament\Infolists\Components\Entry`, supports `heading()`, `grouped()`, `list()`)
- Table Column: `LaraZeus\ListGroup\Table\ListColumn` (extends `Filament\Tables\Columns\Column`, renders items as badge links)
- Item Builder: `LaraZeus\ListGroup\Item\ListItem` (`Arrayable` DTO with `make()`, `id()`, `label()`, `url()`, `icon()`, `color()`, `tooltip()`, `badge()`, `openInNewTab()`)
- ServiceProvider: `LaraZeus\ListGroup\ListGroupServiceProvider` (package name: `zeus-list-group`, loads views)
- No Filament `Plugin` class, config file, or migrations.

### Rules & Anti-Patterns

- **Always call `->id(...)` and `->url(...)` on `ListItem`**: `ListItem::$id` is uninitialized by default (calling `toArray()` without `->id()` throws an `Error`), and the Blade views read `$item['url']` directly without a null-coalescing fallback.
- **Return an array of `ListItem` (or arrays) from `->state(...)`**: `ListEntry` and `ListColumn` iterate over `$getState`.
- **Avoid deprecated `ListItem::iconColor()`**: Use `->color(...)` instead.
- **Include package views in Tailwind content**: Ensure `./vendor/lara-zeus/list-group/resources/views/**/*.blade.php` is scanned by your Filament theme/Tailwind setup so utility classes compile.

=== lara-zeus/mark/core rules ===

# Lara Zeus Mark (`lara-zeus/mark`)

Ready-to-use Laravel marking system (likes, bookmarks, ratings, and custom marks) with Eloquent traits, migrations, and a Filament form field (`LaraZeus\Mark\Forms\Components\Mark`).

## Key Classes & Traits

- **Facade & Manager**: `LaraZeus\Mark\Facades\Mark` (`LaraZeus\Mark\Mark`)
- **Filament Field**: `LaraZeus\Mark\Forms\Components\Mark` (extends `Filament\Forms\Components\Field`)
- **Pivot Models**: `MarkLike`, `MarkBookmark`, `MarkRate` under `LaraZeus\Mark\Models\`
- **Marker (User) Traits**: `LaraZeus\Mark\Traits\Like\HasLikes`, `LaraZeus\Mark\Traits\Bookmark\HasBookmarks`, `LaraZeus\Mark\Traits\Rating\HasRatings`
- **Markable (Target Model) Traits**: `LaraZeus\Mark\Traits\Like\Likeable`, `LaraZeus\Mark\Traits\Bookmark\Bookmarkable`, `LaraZeus\Mark\Traits\Rating\Rateable`

## Rules & Anti-Patterns

- **No Filament Panel Plugin**: Do not register a panel plugin; `Mark` is a standalone form field + Eloquent trait package.
- **Always configure the Marker model**: Call `Mark::markerModel(User::class)` via `LaraZeus\Mark\Facades\Mark` in `AppServiceProvider::boot()` — omitting it throws `RuntimeException('Marker Model is not set.')`.
- **Publish and run migrations**: Publish with `php artisan vendor:publish --tag=zeus-mark-migrations` and keep only the mark tables you need before `php artisan migrate`.
- **Theme CSS**: Add `@source '../../../../vendor/lara-zeus/mark/resources/views/**/*.blade.php';` to your Filament custom theme CSS.
- **Relationships on the Filament field**: Call `->relationship()` (uses `MorphOne`/`MorphMany` on the record) when saving marks for the authenticated `Model` user.

=== lara-zeus/matrix-choice/core rules ===

# Lara Zeus Matrix Choice (`lara-zeus/matrix-choice`)

Multiple-choice grid (matrix) form component for FilamentPHP supporting radio and checkbox modes.

## Key Classes

- **Form Component**: `LaraZeus\MatrixChoice\Components\Matrix` (extends `Filament\Forms\Components\CheckboxList`)
- **State Cast**: `LaraZeus\MatrixChoice\MatrixStateCast` (extends `Filament\Schemas\Components\StateCasts\OptionsArrayStateCast`)
- **Service Provider**: `LaraZeus\MatrixChoice\MatrixChoiceServiceProvider` (`$name = 'zeus-matrix-choice'`)

## Rules & Anti-Patterns

- **No Filament Panel Plugin**: Do not register a panel plugin; use `Matrix` directly in Filament form schemas.
- **Model Casting**: Cast the bound Eloquent attribute to `'array'` (or `'json'`) on the model because `Matrix` stores nested row-to-column selections.
- **Row selection requirement**: `rowSelectRequired` defaults to `true`, enforcing a selection for every row in `rowData()`. Pass `->rowSelectRequired(false)` if rows are optional.
- **Radio vs Checkbox mode**: Uses radio buttons (`->asRadio()`) by default; call `->asCheckbox()` for multi-select per row.
- **Theme CSS**: Ensure `./vendor/lara-zeus/matrix-choice/resources/views/**/*.blade.php` is scanned by Tailwind (`@source` in your Filament custom theme CSS).

=== lara-zeus/popover/core rules ===

# Lara Zeus Popover (`lara-zeus/popover`)

FilamentPHP components for displaying custom Alpine `x-float` popovers in tables, infolists, and forms.

## Key Classes & Traits

- **Table Column**: `LaraZeus\Popover\Tables\PopoverColumn` (extends `Filament\Tables\Columns\Column`)
- **Infolist Entry**: `LaraZeus\Popover\Infolists\PopoverEntry` (extends `Filament\Infolists\Components\Entry`)
- **Form Component**: `LaraZeus\Popover\Form\PopoverForm` (extends `Filament\Forms\Components\TextInput`; note singular `Form` namespace)
- **Shared Concern**: `LaraZeus\Popover\Concerns\HasPopover`
- **Service Provider**: `LaraZeus\Popover\PopoverServiceProvider` (`$name = 'zeus-popover'`)

## Rules & Anti-Patterns

- **No Filament Panel Plugin**: Do not register a panel plugin; use `PopoverColumn`, `PopoverEntry`, and `PopoverForm` directly.
- **Namespace accuracy**: `PopoverForm` lives under `LaraZeus\Popover\Form\PopoverForm` (singular `Form`), not `Forms`.
- **`popOverMaxWidth()` expects a pixel number string**: Defaults to `'300'` and renders `w-[{value}px]` (do not include `px`).
- **Table row clicks**: `PopoverColumn` calls `$this->disabledClick()` in `setUp()` so clicking the trigger does not navigate away on row click.
- **Theme CSS**: Add `@source '../../../../vendor/lara-zeus/popover/resources/views/**/*.blade.php';` to your Filament custom theme CSS if popover styling is missing.

=== lara-zeus/progress/core rules ===

# Lara Zeus Progress (`lara-zeus/progress`)

FilamentPHP table columns and infolist entries for visualizing progress as horizontal bars or circular rings.

## Key Classes

- **Table Columns**:
  - `LaraZeus\Progress\Tables\Columns\ProgressBar` (extends `LaraZeus\Progress\Tables\Columns\Progress`)
  - `LaraZeus\Progress\Tables\Columns\CircleProgress` (extends `LaraZeus\Progress\Tables\Columns\Progress`)
- **Infolist Entries**:
  - `LaraZeus\Progress\Infolists\Components\ProgressBarEntry` (extends `LaraZeus\Progress\Infolists\Components\ProgressEntry`)
  - `LaraZeus\Progress\Infolists\Components\CircleProgressEntry` (extends `LaraZeus\Progress\Infolists\Components\ProgressEntry`)
- **Service Provider**: `LaraZeus\Progress\ProgressServiceProvider` (`->name('lara-zeus-progress')`)

## Rules & Anti-Patterns

- **No Filament Panel Plugin**: Do not register a panel plugin; use the column/entry classes directly.
- **Required array state shape**: Both `Progress` and `ProgressEntry` call `getProgressData(array $state)` expecting `['total' => int|float, 'progress' => int|float]`. Always supply this shape via `->getStateUsing(...)` (or an array model attribute); passing `null` or a scalar triggers a `TypeError`.
- **Hide percentage label**: Call `->hideProgressValue()` (sets `$canShow = false`) when only the visual bar/circle should be shown.
- **Theme CSS**: Add `@source "../../vendor/lara-zeus/progress/resources/views/**/*.blade.php";` to your CSS when using Tailwind CSS v4.

=== lara-zeus/qr/core rules ===

# Lara Zeus Qr (`lara-zeus/qr`)

FilamentPHP QR code input field, interactive designer modal/slide-over, and rendering facade powered by `lara-zeus/simple-qrcode`.

## Key Classes

- **Form Component**: `LaraZeus\Qr\Components\Qr` (extends `Filament\Forms\Components\Field`)
- **Facade**: `LaraZeus\Qr\Facades\Qr` (provides `getDefaultOptions()`, `getFormSchema()`, `render()`, `output()`)
- **Action**: `LaraZeus\Qr\Actions\QrOptionsAction` (extends `Filament\Actions\Action`)
- **Color Helper**: `LaraZeus\Qr\Facades\ColorManager`
- **Service Provider**: `LaraZeus\Qr\QrServiceProvider` (`$name = 'zeus-qr'`, registers `AlpineComponent::make('qr', ...)` under `'lara-zeus/qr'`)

## Rules & Anti-Patterns

- **No Filament Panel Plugin**: Do not register a panel plugin; use `LaraZeus\Qr\Components\Qr`, `QrOptionsAction`, or `LaraZeus\Qr\Facades\Qr` directly.
- **Two database columns & array cast**: The `Qr` field stores the URL/data in the field's column (e.g. `qr_code`) and design configuration in a separate column (`options` by default, configurable via `->optionsColumn('...')`). Cast the options column to `'array'` on the Eloquent model.
- **No SVG logos**: Logo uploads only support `png, jpg, jpeg, gif, webp`; SVG files are explicitly rejected.
- **Downloadable rendering**: `Qr::render(...)` returns an `HtmlString` with the QR image and download UI (`zeus-qr::download`), whereas `Qr::output(...)` returns only the raw QR `HtmlString`.

=== lara-zeus/quantity/core rules ===

# Lara Zeus Quantity (`lara-zeus/quantity`)

FilamentPHP numeric input component with user-friendly Alpine increment/decrement controls.

## Key Classes

- **Form Component**: `LaraZeus\Quantity\Components\Quantity` (extends `Filament\Forms\Components\TextInput`)
- **Facade**: `LaraZeus\Quantity\Facades\Quantity`
- **Service Provider**: `LaraZeus\Quantity\QuantityServiceProvider` (`$name = 'zeus-quantity'`)

## Rules & Anti-Patterns

- **No Filament Panel Plugin**: Do not register a panel plugin; use `LaraZeus\Quantity\Components\Quantity` directly in Filament form schemas.
- **Use `->steps()`, not `->step()`**: The Alpine increment/decrement buttons read `$getSteps()` configured via `->steps(int|float|Closure $interval)` (default `1`).
- **Default bounds in Alpine**: If `->minValue()` or `->maxValue()` is omitted, the frontend stepper defaults `minValue` to `0` and `maxValue` to `1000000`. Set `->minValue(...)` explicitly if negative numbers are allowed.
- **Theme CSS**: Add `@source '../../../../vendor/lara-zeus/quantity/resources/views/**/*.blade.php';` to your Filament custom theme CSS so button styles compile cleanly.

=== lara-zeus/replies/core rules ===

## Lara Zeus Replies (`lara-zeus/replies`)

Morph-based commenting and nested replies system for Laravel & FilamentPHP with an included Livewire chat-style comments component.

### Key Classes & Traits

- Plugin: `LaraZeus\Replies\RepliesPlugin` (extends `LaraZeus\FilamentPluginTools\FilamentPluginTools`, ID `zeus-replies`, supports `->models([...])`)
- Commentable trait: `LaraZeus\Replies\Traits\HasComments` (`comments()`, `comment(string $comment)`, `commentAsUser(?Model $user, string $comment)`)
- Commentator contract & trait: `LaraZeus\Replies\Contracts\Commentator` (`needsCommentApproval(mixed $model): bool`), `LaraZeus\Replies\Traits\CanComment`
- Model: `LaraZeus\Replies\Models\Comment` (uses `HasComments` for nested replies, `scopeApproved`, `commentable()`, `commentator()`, `approve()`, `disapprove()`)
- Livewire component: `LaraZeus\Replies\Livewire\Comments` (alias `replies.comments`, takes `:item="$model"`)
- Events: `LaraZeus\Replies\Events\CommentAdded`, `LaraZeus\Replies\Events\CommentDeleted` (both carry `public Comment $comment`)
- Config: `config/zeus-replies.php` (`table-prefix`, `models`, `delete_replies_along_comments`, `comments-editor-toolbar`, `chat_polling`)

### Rules & Pitfalls

- Always implement `Commentator` on your User model (or use `CanComment`) if you want `needsCommentApproval($model)` checked; users not implementing `Commentator` create unapproved (`is_approved = false`) comments.
- Do not use `RepliesServiceProvider`'s `zeus-replies-migrations` tag blindly without verifying: `RepliesServiceProvider` currently lists `create_bookmarks_table` instead of the actual stub `database/migrations/create_comments_table.php.stub`, and `Comment` does not set `$table` from `zeus-replies.table-prefix` (`replies_`)—align your migration table name and `Comment` subclass if using a custom prefix.
- The `replies.blade.php` view accesses `auth()->user()->id` directly and renders `<x-zeus::user-card>`; ensure users are authenticated when rendering `@livewire('replies.comments', ['item' => $model])`.

=== lara-zeus/simple-qrcode/core rules ===

## Lara Zeus Simple QrCode (`lara-zeus/simple-qrcode`)

QR code generator wrapper for Laravel built on `bacon/bacon-qr-code` (fork of `SimpleSoftwareIO/simple-qrcode`).

### Key Classes & Facade

- Facade: `LaraZeus\QrCode\Facades\QrCode` (resolves `LaraZeus\QrCode\Generator` with `clearResolvedInstance()` so each facade call gets a fresh instance)
- Generator: `LaraZeus\QrCode\Generator` (usable directly outside Laravel via `new Generator`)
- ServiceProvider: `LaraZeus\QrCode\QrCodeServiceProvider` (binds `'qrcode'` and provides `Generator::class`)
- DataTypes (`LaraZeus\QrCode\DataTypes\*`, invoked dynamically via `__call`): `BTC`, `Email`, `Geo`, `PhoneNumber`, `SMS`, `WiFi`
- Image helpers: `LaraZeus\QrCode\Image`, `LaraZeus\QrCode\ImageMerge`

### Rules & Pitfalls

- Default output format is `svg`, and in Laravel `generate()` returns an `Illuminate\Support\HtmlString` (unless `$filename` is passed, in which case it writes to disk and returns `void`).
- PNG output (`format('png')`), `merge()`, and `mergeString()` require the PHP `imagick` extension (`ImagickImageBackEnd`) and `ext-gd`; `merge()` / `mergeString()` only apply when `format('png')` is selected.
- Call fluent builder methods (`size()`, `format()`, `color()`, `backgroundColor()`, `gradient()`, `eye()`, `eyeColor()`, `style()`, `margin()`, `encoding()`, `errorCorrection()`) BEFORE `generate()` or DataType helpers (`BTC()`, `email()`, `geo()`, `phoneNumber()`, `SMS()`, `wiFi()`).
- Always use `LaraZeus\QrCode\Facades\QrCode` (not `SimpleSoftwareIO\QrCode\Facades\QrCode`).

=== lara-zeus/sky/core rules ===

## Lara Zeus Sky (`lara-zeus/sky`)

Lara Zeus Sky is a Filament v5 CMS package providing posts, pages, tags/categories, FAQs, a media/file library, and a navigation menu builder with frontend Livewire routes and headless mode support.

### Key Classes & Components

- Plugin: `LaraZeus\Sky\SkyPlugin` (ID: `zeus-sky`)
- Service provider: `LaraZeus\Sky\SkyServiceProvider` (`$name = 'zeus-sky'`)
- Filament resources (`LaraZeus\Sky\Filament\Resources\*`): `PostResource`, `PageResource`, `FaqResource`, `LibraryResource`, `TagResource`, `NavigationResource`
- Models (`LaraZeus\Sky\Models\*`): `Post`, `Faq`, `Library`, `Tag`, `Navigation` (`Navigation::fromHandle(string $handle)`)
- Enum: `LaraZeus\Sky\Enums\PostStatus`
- Editors: `LaraZeus\Sky\Editors\RichEditor`, `MarkdownEditor`, `TinyEditor`; contract `LaraZeus\Sky\Classes\ContentEditor`
- Frontend Livewire components (`LaraZeus\Sky\Livewire\*`): `Posts`, `Post`, `Page`, `Tags`, `Faq`, `Library`, `LibraryItem`, `LibraryTag`

### Rules & Anti-Patterns

- Register `SpatieTranslatablePlugin::make()->defaultLocales([...])` alongside `SkyPlugin::make()` in your Filament panel, because `Post`, `Faq`, `Library`, and `Tag` use `Spatie\Translatable\HasTranslations`.
- Custom content editors must implement `LaraZeus\Sky\Classes\ContentEditor` (under `Classes`, not `Editors`).
- Set `'headless' => true` in `config/zeus-sky.php` if you only want the Filament admin CMS without registering frontend `routes/web.php`.
- Do not call `vendor:publish` alone without Spatie dependencies' migrations: `php artisan sky:install` also publishes `Spatie\Tags\TagsServiceProvider` (`tags-migrations`) and `medialibrary-migrations`.

=== lara-zeus/spatie-translatable/core rules ===

## Lara Zeus Spatie Translatable (`lara-zeus/spatie-translatable`)

Filament v4/v5 support for `spatie/laravel-translatable` (maintained fork of Filament's Spatie Laravel Translatable plugin with session locale persistence, full-locale validation, and translatable relationship support).

### Key Classes & Traits

- Plugin: `LaraZeus\SpatieTranslatable\SpatieTranslatablePlugin` (ID `'spatie-translatable'`)
  - Methods: `defaultLocales(?array)`, `useFallbackLocale(bool = true)`, `validateAllLocales(bool = true)`, `persist(bool = true)`, `showIcon(bool = true)`, `icon(string|BackedEnum|Htmlable)`, `iconColor(string|array|null)`, `iconPosition(TranslatableFieldIconPosition)`, `getLocaleLabelUsing(?Closure)`
- Enum: `LaraZeus\SpatieTranslatable\Enums\TranslatableFieldIconPosition` (`BeforeLabel`, `AfterLabel`)
- Content Driver: `LaraZeus\SpatieTranslatable\SpatieTranslatableContentDriver`
- Resource Trait: `LaraZeus\SpatieTranslatable\Resources\Concerns\Translatable`
- Page Traits (`LaraZeus\SpatieTranslatable\Resources\Pages\*\Concerns\Translatable`):
  - `ListRecords\Concerns\Translatable`, `CreateRecord\Concerns\Translatable`, `EditRecord\Concerns\Translatable`, `ViewRecord\Concerns\Translatable`, `ManageRecords\Concerns\Translatable`
- RelationManager Trait: `LaraZeus\SpatieTranslatable\Resources\RelationManagers\Concerns\Translatable`
- Locale Switcher Action: `LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher` (`Tables\Actions\LocaleSwitcher` is deprecated)
- Supporting Traits: `HasActiveLocaleSwitcher`, `HasTranslatableRelationships`

### Rules & Pitfalls

- **Filament version**: `lara-zeus/spatie-translatable` requires `filament/filament: ^5.0` (v1.x was v4, v2.x is v5). For Filament v3, use `lara-zeus/translatable` (`Filament\` namespace) instead.
- **Namespace**: Always import from `LaraZeus\SpatieTranslatable\...`, never `Filament\SpatieLaravelTranslatablePlugin` or `Filament\Resources\Concerns\Translatable`.
- **Both Resource & Pages need traits**: Applying `Translatable` only to the Resource is not enough—each page (`ListRecords`, `CreateRecord`, `EditRecord`, `ViewRecord`, `ManageRecords`) and `RelationManager` must use its matching `Translatable` trait and include `LocaleSwitcher::make()`.
- **Deprecated action**: Use `LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher::make()` even in `RelationManager::table()->headerActions([...])`; `LaraZeus\SpatieTranslatable\Tables\Actions\LocaleSwitcher` is deprecated.
- **Model requirement**: Models must use `Spatie\Translatable\HasTranslations` and define `$translatable`; otherwise `Translatable::getTranslatableAttributes()` throws `RuntimeException`.

=== lara-zeus/thunder/core rules ===

## Lara Zeus Thunder (`lara-zeus/thunder`)

Lara Zeus Thunder is a Filament help desk and ticketing system built on top of `lara-zeus/bolt`, `lara-zeus/replies`, `lara-zeus/activity-timeline`, `lara-zeus/inline-chart`, and `lara-zeus/quantity`.

### Key Classes & Components

- Plugin: `LaraZeus\Thunder\ThunderPlugin` (ID: `zeus-thunder`, methods: `->models([...])`, `->enums([...])`, `->uploadDisk(...)`, `->uploadDirectory(...)`, `->navigationGroupLabel(...)`, `->hideResources([...])`, `->globallySearchableAttributes([...])`, `->routeNamePrefix(...)`)
- Service provider: `LaraZeus\Thunder\ThunderServiceProvider` (`$name = 'zeus-thunder'`, defines `Gate` abilities from `Abilities::cases()`)
- Bolt extension: `LaraZeus\Thunder\Extensions\Thunder` (implements `LaraZeus\Bolt\Contracts\Extension`)
- User trait: `LaraZeus\Thunder\Concerns\ManageOffice` (`offices()`, `tickets()`, `isSuperAdmin()`, `getUserFullNameAttribute()`)
- Filament resources: `LaraZeus\Thunder\Filament\Resources\OfficeResource`, `TicketResource`
- Models (`LaraZeus\Thunder\Models\*`): `Office`, `OfficeUser`, `Operations`, `Ticket`
- Enums (`LaraZeus\Thunder\Enums\*`): `Abilities`, `Operations`, `Priority`, `TicketsStatus`
- Event & Support: `LaraZeus\Thunder\Events\TicketCreated`, `LaraZeus\Thunder\Support\TicketNo`
- Livewire components (`LaraZeus\Thunder\Livewire\*`): `Offices`, `Office` (`thunder.office`), `ListTickets`, `ShowTicket` (`thunder.show-ticket`)

### Rules & Anti-Patterns

- Paid/Pro package: requires configuring the Lara Zeus Satis repository (`https://larazeus.com/satis`) and license credentials before running `composer require lara-zeus/thunder`.
- Register `SpatieTranslatablePlugin`, `BoltPlugin` (with `LaraZeus\Thunder\Extensions\Thunder::class` in `->extensions([...])`), and `ThunderPlugin::make()` in your panel provider.
- Add `LaraZeus\Thunder\Concerns\ManageOffice` to your `User` model and override `isSuperAdmin()` (default checks `@yourdomain.com`), because `ThunderServiceProvider::gates()` calls `isSuperAdmin()` and `offices()`.
- Set `'comment_class' => \LaraZeus\Replies\Models\Comment::class` in `config/comments.php` for ticket replies to work.
- Use `->models([...])` on `ThunderPlugin::make()`, not `->skyModels([...])`.

=== lara-zeus/tiles/core rules ===

## Lara Zeus Tiles (`lara-zeus/tiles`)

Collection of Filament UI components (`TileLayout`, `TileSelect`, `TileColumn`, `TileEntry`) to display media/avatar + title + description + optional popover/tooltip/icon tiles.

### Key Classes & Traits

- Form Layout Field: `LaraZeus\Tiles\Forms\Components\TileLayout` (extends `Filament\Forms\Components\Field`, uses `HasTile`, `HasTooltip`, supports `->icon(...)`)
- Form Select: `LaraZeus\Tiles\Forms\Components\TileSelect` (extends `Filament\Forms\Components\Select`, uses `LaraZeus\Tiles\Concerns\HasKeys`: `->model(...)`, `->titleKey(...)`, `->imageKey(...)`, `->descriptionKey(...)`)
- Table Column: `LaraZeus\Tiles\Tables\Columns\TileColumn` (extends `Filament\Tables\Columns\Column`, uses `HasTile`, `HasIcon`, calls `$this->disabledClick()`)
- Infolist Entry: `LaraZeus\Tiles\Infolists\Components\TileEntry` (extends `Filament\Infolists\Components\Entry`, uses `HasTile`, `HasIcon`)
- Traits: `LaraZeus\Tiles\Concerns\HasTile` (`image()`, `description()`, `popover()`), `LaraZeus\Tiles\Concerns\HasKeys` (`imageKey()`, `titleKey()`, `descriptionKey()`)
- ServiceProvider: `LaraZeus\Tiles\TilesServiceProvider` (package name `zeus-tiles`, registers `zeus-tiles` views)

### Rules & Pitfalls

- Not a panel plugin: there is no `Plugin` class to register on `Panel`.
- Add `./vendor/lara-zeus/tiles/resources/views/**/*.blade.php` to your Filament theme's Tailwind `content` paths so tile utility classes are compiled.
- `TileSelect` queries `$component->getModel()` directly and uses `->allowHtml()->native(false)`; when making it `searchable()`, configure searchable columns via `->searchable(['name', 'email'])` (used by `getSearchColumns()`), and always set `->model()`, `->titleKey()`, `->imageKey()`, `->descriptionKey()`.
- `TileColumn` calls `$this->disabledClick()` in `setUp()` to allow clicking the tile to toggle its popover without triggering row clicks.

=== lara-zeus/torch-filament/core rules ===

## Lara Zeus Torch Filament (`lara-zeus/torch-filament`)

Filament Infolist entry (`TorchEntry`) for server-side syntax highlighting powered by `torchlight/engine` (no Node.js or external API required).

### Key Classes

- Infolist Entry: `LaraZeus\TorchFilament\Infolists\TorchEntry` (extends `Filament\Infolists\Components\Entry`, renders view `zeus-torch-filament::infolists.code`)
  - `->theme(array $theme)` (default: `['light' => 'github-light', 'dark' => 'github-dark']`)
  - `->grammar(string $grammar)` (default: `'php'`)
  - `->withGutter(bool $condition = true)` (default: `true`)
  - `->withWrapper(bool $condition = true)` (default: `false`)
- ServiceProvider: `LaraZeus\TorchFilament\TorchFilamentServiceProvider` (package name `zeus-torch-filament`)

### Rules & Pitfalls

- Not a panel plugin: use `LaraZeus\TorchFilament\Infolists\TorchEntry` directly inside Filament Infolists/Schemas.
- `TorchEntry` is read-only display (`Entry`); it is not a Form input/editor component.
- `theme()` expects an associative array (`['light' => ..., 'dark' => ...]`) compatible with `Torchlight\Engine\Engine::codeToHtml()` (default `'github-light'` / `'github-dark'`).
- Supports Torchlight annotations inside code strings (e.g. `// [tl! focus]`, `// [tl! ++]`, `// [tl! --]`).

=== lara-zeus/wind/core rules ===

## Lara Zeus Wind (`lara-zeus/wind`)

Lara Zeus Wind is a Filament v5 plugin and Livewire contact form package with optional department routing, file uploads/logos, admin inbox management, and lifecycle events.

### Key Classes & Components

- Plugin: `LaraZeus\Wind\WindPlugin` (ID: `zeus-wind`)
- Service provider: `LaraZeus\Wind\WindServiceProvider` (`$name = 'zeus-wind'`)
- Livewire component: `LaraZeus\Wind\Livewire\ContactsForm` (registered as `contact-form`)
- Filament resources: `LaraZeus\Wind\Filament\Resources\DepartmentResource`, `LaraZeus\Wind\Filament\Resources\LetterResource`
- Models: `LaraZeus\Wind\Models\Department`, `LaraZeus\Wind\Models\Letter`
- Events (`LaraZeus\Wind\Events\*`): `LetterSent`, `NewLetterSent`, `ReplySent`

### Rules & Anti-Patterns

- Register `WindPlugin::make()` on your Filament panel; `routes/web.php` only registers the `contact` route when `app('filament')->hasPlugin('zeus-wind')` is true.
- Configure Wind via fluent methods on `WindPlugin::make()` (`->windPrefix()`, `->windModels()`, `->departmentResource()`, etc.) — there is no `config/zeus-wind.php` file.
- Use `WindPlugin::get()->getModel('Department')` / `WindPlugin::get()->getModel('Letter')` instead of hardcoding model classes when overriding models via `->windModels([...])`.

=== lara-zeus/wind-pro/core rules ===

## Lara Zeus Wind Pro (`lara-zeus/wind-pro`)

Lara Zeus Wind Pro is a Filament v5 plugin providing a Mail Inbox page, a direct & audience Mail Sender page, an Outgoing Mail Log with secret redaction and resending, and the Zeus Wind frontend contact form.

### Key Classes & Components

- Plugin: `LaraZeus\WindPro\WindProPlugin` (ID: `zeus-wind-pro`)
- Service provider: `LaraZeus\WindPro\WindProServiceProvider` (`$name = 'zeus-wind-pro'`)
- Livewire component: `LaraZeus\WindPro\Livewire\ContactsForm` (registered as `wind-pro-contact-form`, and `contact-form` when `lara-zeus/wind` is not installed)
- Filament pages: `LaraZeus\WindPro\Filament\Pages\MailInboxPage`, `LaraZeus\WindPro\Filament\Pages\MailSenderPage`
- Filament resources: `LaraZeus\WindPro\Filament\Resources\Departments\DepartmentResource`, `LaraZeus\WindPro\Filament\Resources\MailLogs\MailLogResource`
- Models: `LaraZeus\WindPro\Models\Department`, `LaraZeus\WindPro\Models\Letter`, `LaraZeus\WindPro\Models\MailLog`
- Support & DTOs: `LaraZeus\WindPro\Support\Audience`, `LaraZeus\WindPro\Support\MergeTagParser`, `LaraZeus\WindPro\Support\Redactor`, `LaraZeus\WindPro\Data\RecipientDTO`
- Events (`LaraZeus\WindPro\Events\*`): `LetterSent`, `NewLetterSent`, `ReplySent`

### Rules & Anti-Patterns

- **Config Split**: Frontend routes (`domain`, `headless`, `prefix`, `middleware`), `models`, queue/chunk/rate-limit, `from`, redaction rules, and `retention_days` live in `config/zeus-wind-pro.php`. Filament panel options (`->audiences()`, `->mailTypes()`, `->allowManualRecipients()`, `->defaultMailable()`, `->canAccess()`, navigation, badges) live on `WindProPlugin::make()`.
- **Upgrading from `lara-zeus/wind`**: Comment out or remove `WindPlugin::make()` in your `PanelProvider`, remove `config/zeus-wind.php` if uninstalling `lara-zeus/wind`, and replace `LaraZeus\Wind\*` imports with `LaraZeus\WindPro\*`.
- Use `WindProPlugin::getModel('Department' | 'Letter' | 'MailLog')` instead of hardcoding model classes.

</laravel-boost-guidelines>
