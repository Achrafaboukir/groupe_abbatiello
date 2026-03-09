<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\Brand;
use App\Models\Store;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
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
                ->nullable(),
            Select::make('store_id')
                ->label('Store')
                ->options(Store::query()->orderBy('name')->pluck('name', 'id'))
                ->searchable()
                ->nullable(),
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
            TextInput::make('role')
                ->maxLength(120),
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
            DatePicker::make('hired_at'),
            DatePicker::make('terminated_at'),
            TextInput::make('termination_reason')
                ->maxLength(255),
            DatePicker::make('work_stoppage_start_date'),
            DatePicker::make('work_stoppage_end_date'),
            DatePicker::make('birth_date'),
        ]);
    }
}
