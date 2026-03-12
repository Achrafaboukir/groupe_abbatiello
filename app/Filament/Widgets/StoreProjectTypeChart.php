<?php

namespace App\Filament\Widgets;

use App\Models\Store;
use Filament\Widgets\ChartWidget;

class StoreProjectTypeChart extends ChartWidget
{
    protected int | string | array $columnSpan = [
        'default' => 'full',
        'xl' => 2,
    ];

    public function getHeading(): string
    {
        return __('app.widgets.store_project_type.heading');
    }

    public function getDescription(): ?string
    {
        return __('app.widgets.store_project_type.description');
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $rows = Store::query()
            ->selectRaw("COALESCE(NULLIF(project_type, ''), 'Unspecified') as project_type")
            ->selectRaw('COUNT(*) as total')
            ->groupBy('project_type')
            ->orderBy('project_type')
            ->get();

        return [
            'datasets' => [[
                'label' => __('app.widgets.store_project_type.stores_dataset'),
                'data' => $rows->pluck('total')->all(),
            ]],
            'labels' => $rows
                ->pluck('project_type')
                ->map(fn (?string $state): string => match ($state) {
                    'New' => __('app.project_types.new'),
                    'Corporate' => __('app.project_types.corporate'),
                    'Takeover' => __('app.project_types.takeover'),
                    'Sale' => __('app.project_types.sale'),
                    default => __('app.project_types.unspecified'),
                })
                ->all(),
        ];
    }
}
