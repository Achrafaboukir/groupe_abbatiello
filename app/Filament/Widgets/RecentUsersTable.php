<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentUsersTable extends TableWidget
{
    protected int | string | array $columnSpan = [
        'default' => 'full',
        'xl' => 1,
    ];

    public function table(Table $table): Table
    {
        return $table
            ->query(User::query()->latest())
            ->heading(__('app.widgets.recent_users.heading'))
            ->defaultPaginationPageOption(5)
            ->columns([
                TextColumn::make('full_name')
                    ->label(__('app.fields.user'))
                    ->searchable(),
                TextColumn::make('role')
                    ->label(__('app.fields.role'))
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'admin' => __('app.roles.admin'),
                        'franchise' => __('app.roles.franchise'),
                        'manager' => __('app.roles.manager'),
                        'employe' => __('app.roles.employe'),
                        default => (string) $state,
                    })
                    ->badge(),
                TextColumn::make('brand.name')
                    ->label(__('app.fields.brand'))
                    ->toggleable(),
                TextColumn::make('store.name')
                    ->label(__('app.fields.store'))
                    ->toggleable(),
                IconColumn::make('is_active')
                    ->label(__('app.fields.is_active'))
                    ->boolean(),
                TextColumn::make('created_at')
                    ->since()
                    ->label(__('app.fields.created_at')),
            ]);
    }
}
