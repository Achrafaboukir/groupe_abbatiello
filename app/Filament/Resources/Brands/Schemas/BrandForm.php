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
                ->label(__('app.fields.name'))
                ->required()
                ->maxLength(255),
            TextInput::make('tag')
                ->label(__('app.fields.tag'))
                ->required()
                ->maxLength(50)
                ->unique(ignoreRecord: true)
                ->rule('regex:/^[A-Z0-9_]+$/')
                ->helperText(__('app.helpers.brand_tag_format')),
            FileUpload::make('logo')
                ->label(__('app.fields.logo'))
                ->image()
                ->disk('public')
                ->directory('brands/logos')
                ->visibility('public'),
            FileUpload::make('favicon')
                ->label(__('app.fields.favicon'))
                ->image()
                ->disk('public')
                ->directory('brands/favicons')
                ->visibility('public'),
            TextInput::make('sms_phone_number')
                ->label(__('app.fields.sms_phone_number'))
                ->tel()
                ->maxLength(50),
            TextInput::make('email_from_address')
                ->label(__('app.fields.email_from_address'))
                ->email()
                ->maxLength(255),
            TextInput::make('email_from_name')
                ->label(__('app.fields.email_from_name'))
                ->maxLength(255),
            Select::make('theme_id')
                ->label(__('app.fields.theme'))
                ->relationship('theme', 'name')
                ->searchable()
                ->preload(),
            KeyValue::make('design_config')
                ->label(__('app.fields.design_config'))
                ->keyLabel(__('app.fields.setting'))
                ->valueLabel(__('app.fields.value'))
                ->addActionLabel(__('app.actions.add_setting')),
            KeyValue::make('links')
                ->label(__('app.fields.links'))
                ->keyLabel(__('app.fields.link_name'))
                ->valueLabel(__('app.fields.url'))
                ->addActionLabel(__('app.actions.add_link')),
        ]);
    }
}
