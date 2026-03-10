<?php

namespace App\Filament\Widgets;

use App\Models\Brand;
use App\Models\Store;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FranchiseOverviewStats extends StatsOverviewWidget
{
    protected ?string $heading = 'Franchise Overview';

    protected int | string | array $columnSpan = 'full';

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
            Stat::make('Brands', number_format($brandsCount))
                ->description('Total brands managed in the network')
                ->color('warning')
                ->icon('heroicon-o-building-storefront'),

            Stat::make('Stores', number_format($storesCount))
                ->description("{$activeStoresCount} active ({$activeStoresRate}%)")
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->icon('heroicon-o-map-pin'),

            Stat::make('Users', number_format($usersCount))
                ->description("{$activeUsersCount} active ({$activeUsersRate}%)")
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('info')
                ->icon('heroicon-o-users'),
        ];
    }
}
