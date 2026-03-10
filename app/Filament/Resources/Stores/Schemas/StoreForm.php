<?php

namespace App\Filament\Resources\Stores\Schemas;

use App\Models\Brand;
use App\Models\Store;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class StoreForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('brand_id')
                ->label('Brand')
                ->options(Brand::query()->orderBy('name')->pluck('name', 'id'))
                ->searchable()
                ->required(),
            Select::make('core_store_id')
                ->label('Parent store')
                ->options(Store::query()->orderBy('name')->pluck('name', 'id'))
                ->searchable()
                ->nullable(),
            TextInput::make('name')
                ->required()
                ->maxLength(255),
            TextInput::make('slug')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),
            TextInput::make('franchise_number')
                ->maxLength(100),
            Select::make('project_type')
                ->options([
                    'New' => 'New',
                    'Corporate' => 'Corporate',
                    'Takeover' => 'Takeover',
                    'Sale' => 'Sale',
                ])
                ->searchable()
                ->nullable(),
            TextInput::make('primary_color')
                ->maxLength(30),
            TextInput::make('secondary_color')
                ->maxLength(30),
            FileUpload::make('logo')
                ->image()
                ->disk('public')
                ->directory('stores/logos')
                ->visibility('public'),
            TextInput::make('address')
                ->maxLength(255),
            TextInput::make('city')
                ->maxLength(120),
            TextInput::make('state')
                ->maxLength(120),
            TextInput::make('zip_code')
                ->maxLength(30),
            TextInput::make('phone')
                ->tel()
                ->maxLength(50),
            TextInput::make('email')
                ->email()
                ->maxLength(255),
            DatePicker::make('start_date'),
            DatePicker::make('expected_opening_date'),
            Toggle::make('is_active')
                ->default(true),
        ]);
    }
}
