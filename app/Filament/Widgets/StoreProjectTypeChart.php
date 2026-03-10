<?php

namespace App\Filament\Widgets;

use App\Models\Store;
use Filament\Widgets\ChartWidget;

class StoreProjectTypeChart extends ChartWidget
{
    protected ?string $heading = 'Store Projects by Type';

    protected ?string $description = 'Distribution of store projects across the franchise network.';

    protected int | string | array $columnSpan = [
        'default' => 'full',
        'xl' => 2,
    ];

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
                'label' => 'Stores',
                'data' => $rows->pluck('total')->all(),
            ]],
            'labels' => $rows->pluck('project_type')->all(),
        ];
    }
}
