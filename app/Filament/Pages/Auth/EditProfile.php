<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EditProfile extends BaseEditProfile
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('first_name')
                    ->label(__('app.fields.first_name'))
                    ->required()
                    ->maxLength(100)
                    ->autofocus(),
                TextInput::make('last_name')
                    ->label(__('app.fields.last_name'))
                    ->required()
                    ->maxLength(100),
                $this->getEmailFormComponent(),
                Select::make('locale')
                    ->label(__('app.fields.language'))
                    ->options([
                        'fr' => __('app.language.french'),
                        'en' => __('app.language.english'),
                    ])
                    ->required(),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
                $this->getCurrentPasswordFormComponent(),
            ]);
    }
}
