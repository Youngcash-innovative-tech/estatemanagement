<?php

namespace App\Filament\Resources\Footers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FooterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('company_name')
                    ->required(),
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('facebook')
                    ->default(null),
                TextInput::make('twitter')
                    ->default(null),
                TextInput::make('instagram')
                    ->default(null),
                TextInput::make('linkedin')
                    ->default(null),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->default(null),
                TextInput::make('phone')
                    ->tel()
                    ->default(null),
                TextInput::make('address')
                    ->default(null),
                TextInput::make('copyright')
                    ->default(null),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
