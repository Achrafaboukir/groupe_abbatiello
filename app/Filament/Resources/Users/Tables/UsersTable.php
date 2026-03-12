<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('first_name')
            ->columns([
                TextColumn::make('first_name')
                    ->label(__('app.fields.first_name'))
                    ->sortable()
                    ->searchable(),
                TextColumn::make('last_name')
                    ->label(__('app.fields.last_name'))
                    ->sortable()
                    ->searchable(),
                TextColumn::make('email')
                    ->label(__('app.fields.email'))
                    ->searchable(),
                TextColumn::make('brand.name')
                    ->label(__('app.fields.brand'))
                    ->toggleable(),
                TextColumn::make('store.name')
                    ->label(__('app.fields.store'))
                    ->toggleable(),
                TextColumn::make('role')
                    ->label(__('app.fields.role'))
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'admin' => __('app.roles.admin'),
                        'franchise' => __('app.roles.franchise'),
                        'manager' => __('app.roles.manager'),
                        'employe' => __('app.roles.employe'),
                        default => (string) $state,
                    })
                    ->toggleable(),
                IconColumn::make('is_active')
                    ->boolean()
                    ->label(__('app.fields.is_active')),
            ])
            ->filters([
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
