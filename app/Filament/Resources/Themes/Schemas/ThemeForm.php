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
                    ->required()
                    ->maxLength(255),
                TextInput::make('font_family')
                    ->label('Font family')
                    ->maxLength(255),
                ColorPicker::make('background_color'),
                ColorPicker::make('primary_color'),
                ColorPicker::make('secondary_color'),
                ColorPicker::make('text_color'),
            ]);
    }
}
