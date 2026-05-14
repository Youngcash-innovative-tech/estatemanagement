<?php

namespace App\Filament\Resources\FeaturedProperties\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FeaturedPropertyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                TextInput::make('location')
                    ->required(),
                TextInput::make('city')
                    ->default(null),
                Select::make('type')
                    ->options([
            'house' => 'House',
            'apartment' => 'Apartment',
            'villa' => 'Villa',
            'commercial' => 'Commercial',
        ])
                    ->required(),
                Select::make('status')
                    ->options(['sale' => 'Sale', 'rent' => 'Rent', 'buy' => 'Buy'])
                    ->required(),
                TextInput::make('bedrooms')
                    ->numeric()
                    ->default(null),
                TextInput::make('bathrooms')
                    ->numeric()
                    ->default(null),
                TextInput::make('area')
                    ->numeric()
                    ->default(null),
                Toggle::make('is_featured')
                    ->required(),
                Toggle::make('is_new')
                    ->required(),
                Toggle::make('is_hot')
                    ->required(),
                FileUpload::make('main_image')
                    ->image(),
                TextInput::make('agent_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
