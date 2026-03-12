<?php

namespace App\Filament\Widgets;

use App\Models\Brand;
use App\Models\Store;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FranchiseOverviewStats extends StatsOverviewWidget
{
    protected int | string | array $columnSpan = 'full';

    protected function getHeading(): ?string
    {
        return __('app.widgets.franchise_overview.heading');
    }

    protected function getStats(): array
    {
        $brandsCount = Brand::query()->count();
        $storesCount = Store::query()->count();
        $activeStoresCount = Store::query()->where('is_active', true)->count();
        $usersCount = User::query()->count();
        $activeUsersCount = User::query()->where('is_active', true)->count();

        $activeStoresRate = $storesCount > 0
            ? round(($activeStoresCount / $storesCount) * 100)
            : 0;

        $activeUsersRate = $usersCount > 0
            ? round(($activeUsersCount / $usersCount) * 100)
            : 0;

        return [
            Stat::make(__('app.widgets.franchise_overview.brands'), number_format($brandsCount))
                ->description(__('app.widgets.franchise_overview.total_brands_managed'))
                ->color('warning')
                ->icon('heroicon-o-building-storefront'),

            Stat::make(__('app.widgets.franchise_overview.stores'), number_format($storesCount))
                ->description(__('app.widgets.franchise_overview.active_ratio', [
                    'count' => $activeStoresCount,
                    'rate' => $activeStoresRate,
                ]))
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->icon('heroicon-o-map-pin'),

            Stat::make(__('app.widgets.franchise_overview.users'), number_format($usersCount))
                ->description(__('app.widgets.franchise_overview.active_ratio', [
                    'count' => $activeUsersCount,
                    'rate' => $activeUsersRate,
                ]))
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('info')
                ->icon('heroicon-o-users'),
        ];
    }
}
