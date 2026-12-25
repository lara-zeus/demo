<?php

namespace App\Providers\Filament;

use App\CuratedBySwis;
use App\Filament\Pages\Auth\Login;
use App\Filament\Pages\DashboardPage;
use App\Filament\Pages\Tiles;
use App\Filament\Pages\Widgets\GitDownChart;
use App\Filament\Pages\Widgets\GitStarsChart;
use App\Filament\Resources\CarResource;
use App\Filament\Resources\UserResource;
use App\Models\Post;
use App\Zeus\CustomSchema\Field;
use App\Zeus\CustomSchema\Form;
use App\Zeus\CustomSchema\Section;
use Archilex\AdvancedTables\Enums\FavoritesBarTheme;
use Archilex\AdvancedTables\Plugin\AdvancedTablesPlugin;
use Archilex\AdvancedTables\Resources\UserViewResource;
use Awcodes\Versions\VersionsPlugin;
use Awcodes\Versions\VersionsWidget;
use DiogoGPinto\AuthUIEnhancer\AuthUIEnhancerPlugin;
use Exception;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use LaraZeus\Athena\AthenaPlugin;
use LaraZeus\Athena\Extensions\Athena;
use LaraZeus\Athena\Filament\Pages\Calendar;
use LaraZeus\Athena\Filament\Resources\RequestResource;
use LaraZeus\Athena\Filament\Resources\ServiceResource;
use LaraZeus\Bolt\BoltPlugin;
use LaraZeus\Bolt\Filament\Resources\CategoryResource;
use LaraZeus\Bolt\Filament\Resources\CollectionResource;
use LaraZeus\Bolt\Filament\Resources\FormResource;
use LaraZeus\BoltPro\Extensions\Grades;
use LaraZeus\Boredom\BoringAvatarPlugin;
use LaraZeus\Boredom\BoringAvatarsProvider;
use LaraZeus\Delia\DeliaPlugin;
use LaraZeus\DynamicDashboard\DynamicDashboardPlugin;
use LaraZeus\Helen\Filament\Resources\LinksResource;
use LaraZeus\Helen\HelenPlugin;
use LaraZeus\Hera\Filament\Resources\SeoScanResource;
use LaraZeus\Hera\HeraPlugin;
use LaraZeus\Iris\Filament\Pages\QuickTranslate;
use LaraZeus\Iris\Filament\Resources\LanguageLines\LanguageLineResource;
use LaraZeus\Iris\Filament\Resources\Languages\LanguageResource;
use LaraZeus\Iris\Filament\Resources\TextVersions\TextVersionResource;
use LaraZeus\Iris\IrisPlugin;
use LaraZeus\Sky\SkyPlugin;
use LaraZeus\SpatieTranslatable\SpatieTranslatablePlugin;
use LaraZeus\Thunder\Extensions\Thunder;
use LaraZeus\Thunder\Filament\Resources\OfficeResource;
use LaraZeus\Thunder\Filament\Resources\TicketResource;
use LaraZeus\Thunder\ThunderPlugin;
use LaraZeus\Wind\WindPlugin;
use LaraZeus\WindPro\Filament\Pages\MailInboxPage;
use LaraZeus\WindPro\Filament\Pages\MailSenderPage;
use LaraZeus\WindPro\Filament\Resources\Departments\DepartmentResource as WindProDepartmentResource;
use LaraZeus\WindPro\Filament\Resources\MailLogs\MailLogResource;
use LaraZeus\WindPro\WindProPlugin;
use Saade\FilamentFullCalendar\FilamentFullCalendarPlugin;
use Swis\Filament\Backgrounds\FilamentBackgroundsPlugin;

class AdminPanelProvider extends PanelProvider
{
    /**
     * @throws Exception
     */
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->defaultAvatarProvider(
                BoringAvatarsProvider::class
            )
            ->databaseNotifications()
            ->homeUrl('/')
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->font('Montserrat')
            ->brandLogo(fn () => view('filament.logo'))
            ->colors([
                ...collect(Color::all())->forget(['slate', 'gray', 'zinc', 'neutral', 'stone'])->toArray(),
                'primary' => Color::generateV3Palette('#45B39D'),
                'secondary' => Color::generateV3Palette('#F1948A'),
            ])

            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth('full')
            ->favicon(asset('favicon.ico'))
            ->navigationGroups([
                NavigationGroup::make()->label('App')
                    ->icon('tabler-brand-appgallery'),
                NavigationGroup::make()
                    ->icon('tabler-bolt')
                    ->label('Bolt & Bolt Pro')
                    ->extraTopbarAttributes(['class' => 'fi-sidebar-group-paid'])
                    ->extraSidebarAttributes(['class' => 'fi-sidebar-group-paid']),
                NavigationGroup::make()
                    ->icon('tabler-bolt')
                    ->label('Thunder')
                    ->extraTopbarAttributes(['class' => 'fi-sidebar-group-paid'])
                    ->extraSidebarAttributes(['class' => 'fi-sidebar-group-paid']),

                NavigationGroup::make()->label('Wind Pro')
                    ->icon('tabler-mail')
                    ->extraTopbarAttributes(['class' => 'fi-sidebar-group-paid'])
                    ->extraSidebarAttributes(['class' => 'fi-sidebar-group-paid']),
                NavigationGroup::make()->label('Iris')
                    ->icon('tabler-language')
                    ->extraTopbarAttributes(['class' => 'fi-sidebar-group-paid'])
                    ->extraSidebarAttributes(['class' => 'fi-sidebar-group-paid']),

                /*NavigationGroup::make()
                    ->icon('tabler-feather')
                    ->label('Hermes')
                    ->extraTopbarAttributes(['class' => 'fi-sidebar-group-paid'])
                    ->extraSidebarAttributes(['class' => 'fi-sidebar-group-paid']),*/
                NavigationGroup::make()
                    ->icon('tabler-crown')
                    ->label('Helen')
                    ->extraTopbarAttributes(['class' => 'fi-sidebar-group-paid'])
                    ->extraSidebarAttributes(['class' => 'fi-sidebar-group-paid']),
                NavigationGroup::make()
                    ->icon('tabler-link')
                    ->label('Hera')
                    ->extraTopbarAttributes(['class' => 'fi-sidebar-group-paid'])
                    ->extraSidebarAttributes(['class' => 'fi-sidebar-group-paid']),
                NavigationGroup::make()
                    ->icon('tabler-calendar-heart')
                    ->label('Athena')
                    ->extraTopbarAttributes(['class' => 'fi-sidebar-group-paid'])
                    ->extraSidebarAttributes(['class' => 'fi-sidebar-group-paid']),
                NavigationGroup::make('Delia')
                    ->icon('tabler-bookmarks-filled'),
                NavigationGroup::make()->label('Sky')
                    ->icon('tabler-wind'),

                NavigationGroup::make()->label('Wind')
                    ->icon('tabler-wind-electricity'),
                NavigationGroup::make()->label('Dynamic Dashboard')
                    ->icon('tabler-cloud-rain'),
                /*NavigationGroup::make()->label('Rhea')
                    ->icon('tabler-bow'),*/
            ])

            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->discoverClusters(in: app_path('Filament/Clusters'), for: 'App\\Filament\\Clusters')
            //
            ->pages([
                Dashboard::class,
                DashboardPage::class,
            ])
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
                VersionsWidget::class,
                GitStarsChart::class,
                GitDownChart::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])

            // plugins
            ->plugins($this->getPlugins())

            // car
            ->renderHook(
                'panels::page.start',
                fn (array $scopes): View => view('filament.hooks.car', ['scopes' => $scopes]),
                scopes: [
                    CarResource::class,
                ],
            )

            // user
            ->renderHook(
                'panels::page.start',
                fn (array $scopes): View => view('filament.hooks.user', ['scopes' => $scopes]),
                scopes: [
                    UserResource::class,
                ],
            )

            // user views resource
            ->renderHook(
                'panels::page.start',
                fn (array $scopes): View => view('filament.hooks.user-view-resource', ['scopes' => $scopes]),
                scopes: [
                    UserViewResource::class,
                ],
            )

            // user views resource
            ->renderHook(
                'panels::page.start',
                fn (array $scopes): View => view('filament.hooks.my-dash', ['scopes' => $scopes]),
                scopes: [
                    DashboardPage::class,
                ],
            )

            // hermes
            /*->renderHook(
                'panels::page.start',
                fn (array $scopes): View => view('filament.hooks.hermes', ['scopes' => $scopes]),
                scopes: [
                    BranchResource::class,
                    MenuItemLabelsResource::class,
                    MenuResource::class,
                    MenuSectionResource::class,
                ],
            )*/

            // Delia
            ->renderHook(
                'panels::page.start',
                fn (array $scopes): View => view('filament.hooks.tiles', ['scopes' => $scopes]),
                scopes: [
                    Tiles::class,
                ],
            )
            // athena
            ->renderHook(
                'panels::page.start',
                fn (array $scopes): View => view('filament.hooks.athena', ['scopes' => $scopes]),
                scopes: [
                    RequestResource::class,
                    ServiceResource::class,
                    Calendar::class,
                ],
            )
            ->renderHook(
                'panels::topbar.start',
                fn (array $scopes): View => view('filament.hooks.store'),
            )
            // thunder
            ->renderHook(
                'panels::page.start',
                fn (array $scopes): View => view('filament.hooks.thunder', ['scopes' => $scopes]),
                scopes: [
                    OfficeResource::class,
                    TicketResource::class,
                ],
            )
            // helen
            ->renderHook(
                'panels::page.start',
                fn (array $scopes): View => view('filament.hooks.helen', ['scopes' => $scopes]),
                scopes: [
                    LinksResource::class,
                ],
            )
            // hera
            ->renderHook(
                'panels::page.start',
                fn (array $scopes): View => view('filament.hooks.hera', ['scopes' => $scopes]),
                scopes: [
                    SeoScanResource::class,
                ],
            )
            // iris
            ->renderHook(
                'panels::page.start',
                fn (array $scopes): View => view('filament.hooks.iris', ['scopes' => $scopes]),
                scopes: [
                    LanguageLineResource::class,
                    LanguageResource::class,
                    TextVersionResource::class,
                    QuickTranslate::class,
                ],
            )
            // wind-pro
            ->renderHook(
                'panels::page.start',
                fn (array $scopes): View => view('filament.hooks.wind-pro', ['scopes' => $scopes]),
                scopes: [
                    WindProDepartmentResource::class,
                    MailLogResource::class,
                    MailInboxPage::class,
                    MailSenderPage::class,
                ],
            )
            // bolt
            ->renderHook(
                'panels::page.start',
                fn (array $scopes): View => view('filament.hooks.bolt', ['scopes' => $scopes]),
                scopes: [
                    FormResource::class,
                    CategoryResource::class,
                    CollectionResource::class,
                ],
            )
            // db notice
            /*->renderHook(
                'panels::content.start',
                fn (): View => view('filament.hooks.db-notice'),
            )*/
            // lang
            ->renderHook(
                'panels::user-menu.profile.after',
                fn (): View => view('filament.hooks.lang-switcher'),
            )
            // footer
            ->renderHook(
                'panels::footer',
                fn (): View => view('filament.hooks.footer'),
            )
            // sidebar search
            ->renderHook(PanelsRenderHook::SIDEBAR_NAV_START, fn () => view('filament.hooks.sidebar-searcher'));
    }

    public function getPlugins(): array
    {
        return [
            IrisPlugin::make()
                ->navigationGroupLabel('Iris'),
            AuthUIEnhancerPlugin::make()
                ->showEmptyPanelOnMobile(false)
                ->formPanelPosition('left')
                ->formPanelWidth('40%'),
            FilamentBackgroundsPlugin::make()
                ->remember(1)
                ->imageProvider(
                    CuratedBySwis::make()
                ),
            AdvancedTablesPlugin::make()
                ->resourceNavigationGroup('Bolt & Bolt Pro')
                ->resourceNavigationSort(99)
                ->favoritesBarTheme(FavoritesBarTheme::Filament),
            /*CuratorPlugin::make()
                ->label(fn (): string => __('Media'))
                ->pluralLabel(fn (): string => __('Media'))
                ->navigationIcon('heroicon-o-photo')
                ->navigationGroup(fn (): string => __('Hermes'))
                ->navigationSort(99)
                ->navigationCountBadge(),*/
            VersionsPlugin::make()
                ->widgetSort(4)
                ->hasNavigationView(false)
                ->widgetColumnSpan('full')
                ->items([
                    new MyCustomVersionProvider,
                ]),
            SpatieTranslatablePlugin::make()
                ->showIcon()
                ->defaultLocales(['en', 'pt', 'ko']),
            DeliaPlugin::make(),
            BoringAvatarPlugin::make()
                ->url('https://site.test/avatars'),
            WindPlugin::make(),
            WindProPlugin::make()
                ->departmentResource(false),
            SkyPlugin::make()
                ->models([
                    'Post' => Post::class,
                ]),
            HeraPlugin::make(),
            HelenPlugin::make()
                ->baseDomain('demo.larazeus.com')
                ->prefix('not-so-short/'),

            FilamentFullCalendarPlugin::make(),

            BoltPlugin::make()
                ->hideNavigationBadges()
                ->navigationGroupLabel('Bolt & Bolt Pro')
                ->customSchema([
                    'form' => Form::class,
                    'section' => Section::class,
                    'field' => Field::class,
                ])
                ->formActionsAreSticky(true)
                ->extensions([
                    Thunder::class,
                    Athena::class,
                    Grades::class,
                ]),

            ThunderPlugin::make(),
            AthenaPlugin::make(),
            DynamicDashboardPlugin::make(),
        ];
    }
}
