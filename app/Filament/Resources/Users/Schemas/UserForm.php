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
                ->label(__('app.fields.brand'))
                ->options(Brand::query()->orderBy('name')->pluck('name', 'id'))
                ->searchable()
                ->live()
                // Reset store whenever brand changes to avoid invalid combinations.
                ->afterStateUpdated(fn (Set $set) => $set('store_id', null))
                ->required(),
            Select::make('store_id')
                ->label(__('app.fields.store'))
                ->options(fn (Get $get): array => Store::query()
                    ->when($get('brand_id'), fn ($query, $brandId) => $query->where('brand_id', $brandId))
                    ->orderBy('name')
                    ->pluck('name', 'id')
                    ->all())
                ->searchable()
                ->disabled(fn (Get $get): bool => blank($get('brand_id')))
                ->required(),
            TextInput::make('first_name')
                ->label(__('app.fields.first_name'))
                ->required()
                ->maxLength(100),
            TextInput::make('last_name')
                ->label(__('app.fields.last_name'))
                ->required()
                ->maxLength(100),
            TextInput::make('email')
                ->label(__('app.fields.email'))
                ->email()
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),
            TextInput::make('password')
                ->label(__('app.fields.password'))
                ->password()
                ->revealable()
                ->required(fn (string $operation): bool => $operation === 'create')
                ->dehydrated(fn (?string $state): bool => filled($state))
                ->helperText(__('app.helpers.password_edit')),
            Select::make('role')
                ->label(__('app.fields.role'))
                ->options([
                    'admin' => __('app.roles.admin'),
                    'franchise' => __('app.roles.franchise'),
                    'manager' => __('app.roles.manager'),
                    'employe' => __('app.roles.employe'),
                ])
                ->required(),
            TextInput::make('user_code')
                ->label(__('app.fields.user_code'))
                ->unique(ignoreRecord: true)
                ->maxLength(80),
            Select::make('locale')
                ->label(__('app.fields.language'))
                ->options([
                    'fr' => __('app.language.french'),
                    'en' => __('app.language.english'),
                ])
                ->default('fr')
                ->required(),
            Toggle::make('is_active')
                ->label(__('app.fields.is_active'))
                ->default(true),
            Toggle::make('is_work_stoppage')
                ->label(__('app.fields.is_work_stoppage'))
                ->default(false),
            DatePicker::make('hired_at')
                ->label(__('app.fields.hired_at'))
                ->required(),
            DatePicker::make('terminated_at')
                ->label(__('app.fields.terminated_at')),
            TextInput::make('termination_reason')
                ->label(__('app.fields.termination_reason'))
                ->maxLength(255),
            DatePicker::make('work_stoppage_start_date')
                ->label(__('app.fields.work_stoppage_start_date')),
            DatePicker::make('work_stoppage_end_date')
                ->label(__('app.fields.work_stoppage_end_date')),
            DatePicker::make('birth_date')
                ->label(__('app.fields.birth_date')),
        ]);
    }
}
