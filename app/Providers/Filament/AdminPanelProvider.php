<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\EditProfile;
use App\Http\Middleware\SetLocale;
use App\Filament\Widgets\FranchiseOverviewStats;
use App\Filament\Widgets\RecentStoresTable;
use App\Filament\Widgets\RecentUsersTable;
use App\Filament\Widgets\StoreProjectTypeChart;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\MenuItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandLogo(asset('images/groupe_abbatiello_logo.png'))
            ->profile(EditProfile::class, isSimple: false)
            ->userMenuItems([
                'language-fr' => MenuItem::make()
                    ->label(fn (): string => __('app.language.switch_to_french'))
                    ->icon(Heroicon::Language)
                    ->url(fn (): string => route('locale.switch', ['locale' => 'fr']))
                    ->visible(fn (): bool => app()->getLocale() !== 'fr')
                    ->sort(10),
                'language-en' => MenuItem::make()
                    ->label(fn (): string => __('app.language.switch_to_english'))
                    ->icon(Heroicon::Language)
                    ->url(fn (): string => route('locale.switch', ['locale' => 'en']))
                    ->visible(fn (): bool => app()->getLocale() !== 'en')
                    ->sort(11),
            ])
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                FranchiseOverviewStats::class,
                StoreProjectTypeChart::class,
                RecentStoresTable::class,
                RecentUsersTable::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                SetLocale::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
