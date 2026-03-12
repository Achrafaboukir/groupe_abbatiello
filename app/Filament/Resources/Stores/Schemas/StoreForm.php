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
                ->label(__('app.fields.brand'))
                ->options(Brand::query()->orderBy('name')->pluck('name', 'id'))
                ->searchable()
                ->required(),
            Select::make('core_store_id')
                ->label(__('app.fields.parent_store'))
                ->options(Store::query()->orderBy('name')->pluck('name', 'id'))
                ->searchable()
                ->nullable(),
            TextInput::make('name')
                ->label(__('app.fields.name'))
                ->required()
                ->maxLength(255),
            TextInput::make('slug')
                ->label(__('app.fields.slug'))
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),
            TextInput::make('franchise_number')
                ->label(__('app.fields.franchise_number'))
                ->maxLength(100),
            Select::make('project_type')
                ->label(__('app.fields.project_type'))
                ->options([
                    'New' => __('app.project_types.new'),
                    'Corporate' => __('app.project_types.corporate'),
                    'Takeover' => __('app.project_types.takeover'),
                    'Sale' => __('app.project_types.sale'),
                ])
                ->searchable()
                ->nullable(),
            TextInput::make('primary_color')
                ->label(__('app.fields.primary_color'))
                ->maxLength(30),
            TextInput::make('secondary_color')
                ->label(__('app.fields.secondary_color'))
                ->maxLength(30),
            FileUpload::make('logo')
                ->label(__('app.fields.logo'))
                ->image()
                ->disk('public')
                ->directory('stores/logos')
                ->visibility('public'),
            TextInput::make('address')
                ->label(__('app.fields.address'))
                ->maxLength(255),
            TextInput::make('city')
                ->label(__('app.fields.city'))
                ->maxLength(120),
            TextInput::make('state')
                ->label(__('app.fields.state'))
                ->maxLength(120),
            TextInput::make('zip_code')
                ->label(__('app.fields.zip_code'))
                ->maxLength(30),
            TextInput::make('phone')
                ->label(__('app.fields.phone'))
                ->tel()
                ->maxLength(50),
            TextInput::make('email')
                ->label(__('app.fields.email'))
                ->email()
                ->maxLength(255),
            DatePicker::make('start_date')
                ->label(__('app.fields.start_date')),
            DatePicker::make('expected_opening_date')
                ->label(__('app.fields.expected_opening_date')),
            Toggle::make('is_active')
                ->label(__('app.fields.is_active'))
                ->default(true),
        ]);
    }
}
