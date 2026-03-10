<?php

namespace App\Filament\Resources\Brands\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->required()
                ->maxLength(255),
            TextInput::make('tag')
                ->required()
                ->maxLength(50)
                ->unique(ignoreRecord: true)
                ->rule('regex:/^[A-Z0-9_]+$/')
                ->helperText('Uppercase short code, e.g. BURGER_KING.'),
            FileUpload::make('logo')
                ->image()
                ->disk('public')
                ->directory('brands/logos')
                ->visibility('public'),
            FileUpload::make('favicon')
                ->image()
                ->disk('public')
                ->directory('brands/favicons')
                ->visibility('public'),
            TextInput::make('sms_phone_number')
                ->tel()
                ->maxLength(50),
            TextInput::make('email_from_address')
                ->email()
                ->maxLength(255),
            TextInput::make('email_from_name')
                ->maxLength(255),
            Select::make('theme_id')
                ->relationship('theme', 'name')
                ->searchable()
                ->preload(),
            KeyValue::make('design_config')
                ->keyLabel('Setting')
                ->valueLabel('Value')
                ->addActionLabel('Add setting'),
            KeyValue::make('links')
                ->keyLabel('Link name')
                ->valueLabel('URL')
                ->addActionLabel('Add link'),
        ]);
    }
}
