<?php

namespace App\Filament\Resources\Themes\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ThemeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('app.fields.name'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('font_family')
                    ->label(__('app.fields.font_family'))
                    ->maxLength(255),
                ColorPicker::make('background_color')
                    ->label(__('app.fields.background_color')),
                ColorPicker::make('primary_color')
                    ->label(__('app.fields.primary_color')),
                ColorPicker::make('secondary_color')
                    ->label(__('app.fields.secondary_color')),
                ColorPicker::make('text_color')
                    ->label(__('app.fields.text_color')),
            ]);
    }
}
