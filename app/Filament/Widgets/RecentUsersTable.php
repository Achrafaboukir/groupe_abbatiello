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
            ->defaultPaginationPageOption(5)
            ->columns([
                TextColumn::make('full_name')
                    ->label('User')
                    ->searchable(),
                TextColumn::make('role')
                    ->badge(),
                TextColumn::make('brand.name')
                    ->label('Brand')
                    ->toggleable(),
                TextColumn::make('store.name')
                    ->label('Store')
                    ->toggleable(),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->since()
                    ->label('Created'),
            ]);
    }
}
