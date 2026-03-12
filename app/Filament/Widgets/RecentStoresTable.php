<?php

namespace App\Filament\Widgets;

use App\Models\Store;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentStoresTable extends TableWidget
{
    protected int | string | array $columnSpan = [
        'default' => 'full',
        'xl' => 1,
    ];

    public function table(Table $table): Table
    {
        return $table
            ->query(Store::query()->latest())
            ->heading(__('app.widgets.recent_stores.heading'))
            ->defaultPaginationPageOption(5)
            ->columns([
                TextColumn::make('name')
                    ->label(__('app.fields.name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('brand.name')
                    ->label(__('app.fields.brand'))
                    ->badge(),
                TextColumn::make('project_type')
                    ->label(__('app.fields.project'))
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'New' => __('app.project_types.new'),
                        'Corporate' => __('app.project_types.corporate'),
                        'Takeover' => __('app.project_types.takeover'),
                        'Sale' => __('app.project_types.sale'),
                        default => __('app.project_types.unspecified'),
                    })
                    ->badge(),
                IconColumn::make('is_active')
                    ->label(__('app.fields.is_active'))
                    ->boolean(),
                TextColumn::make('updated_at')
                    ->since()
                    ->label(__('app.fields.updated_at')),
            ]);
    }
}
