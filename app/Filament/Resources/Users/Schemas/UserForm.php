<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\Brand;
use App\Models\Store;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('brand_id')
                ->label('Brand')
                ->options(Brand::query()->orderBy('name')->pluck('name', 'id'))
                ->searchable()
                ->live()
                // Reset store whenever brand changes to avoid invalid combinations.
                ->afterStateUpdated(fn (Set $set) => $set('store_id', null))
                ->required(),
            Select::make('store_id')
                ->label('Store')
                ->options(fn (Get $get): array => Store::query()
                    ->when($get('brand_id'), fn ($query, $brandId) => $query->where('brand_id', $brandId))
                    ->orderBy('name')
                    ->pluck('name', 'id')
                    ->all())
                ->searchable()
                ->disabled(fn (Get $get): bool => blank($get('brand_id')))
                ->required(),
            TextInput::make('first_name')
                ->required()
                ->maxLength(100),
            TextInput::make('last_name')
                ->required()
                ->maxLength(100),
            TextInput::make('email')
                ->email()
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),
            TextInput::make('password')
                ->password()
                ->revealable()
                ->required(fn (string $operation): bool => $operation === 'create')
                ->dehydrated(fn (?string $state): bool => filled($state))
                ->helperText('Leave blank to keep current password on edit.'),
            Select::make('role')
                ->options([
                    'admin' => 'Admin',
                    'franchise' => 'Franchise',
                    'manager' => 'Manager',
                    'employe' => 'Employe',
                ])
                ->required(),
            TextInput::make('user_code')
                ->unique(ignoreRecord: true)
                ->maxLength(80),
            Select::make('locale')
                ->options([
                    'fr' => 'French',
                    'en' => 'English',
                ])
                ->default('fr')
                ->required(),
            Toggle::make('is_active')
                ->default(true),
            Toggle::make('is_work_stoppage')
                ->default(false),
            DatePicker::make('hired_at')
                ->required(),
            DatePicker::make('terminated_at'),
            TextInput::make('termination_reason')
                ->maxLength(255),
            DatePicker::make('work_stoppage_start_date'),
            DatePicker::make('work_stoppage_end_date'),
            DatePicker::make('birth_date')
                ->label('Birth Date'),
        ]);
    }
}
