<?php

namespace App\Filament\Resources\Stores\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class StoresTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('brand.name')
                    ->label(__('app.fields.brand'))
                    ->sortable()
                    ->searchable(),
                ImageColumn::make('logo')
                    ->label(__('app.fields.store_logo'))
                    ->square(),
                TextColumn::make('name')
                    ->label(__('app.fields.name'))
                    ->sortable()
                    ->searchable(),
                TextColumn::make('slug')
                    ->label(__('app.fields.slug'))
                    ->searchable(),
                TextColumn::make('project_type')
                    ->label(__('app.fields.project_type'))
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'New' => __('app.project_types.new'),
                        'Corporate' => __('app.project_types.corporate'),
                        'Takeover' => __('app.project_types.takeover'),
                        'Sale' => __('app.project_types.sale'),
                        default => __('app.project_types.unspecified'),
                    })
                    ->badge(),
                IconColumn::make('is_active')
                    ->boolean()
                    ->label(__('app.fields.is_active')),
            ])
            ->filters([
                SelectFilter::make('brand_id')
                    ->label(__('app.fields.brand'))
                    ->relationship('brand', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('project_type')
                    ->label(__('app.fields.project_type'))
                    ->options([
                        'New' => __('app.project_types.new'),
                        'Corporate' => __('app.project_types.corporate'),
                        'Takeover' => __('app.project_types.takeover'),
                        'Sale' => __('app.project_types.sale'),
                    ]),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
                RestoreAction::make(),
                ForceDeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                ]),
            ]);
    }
}
