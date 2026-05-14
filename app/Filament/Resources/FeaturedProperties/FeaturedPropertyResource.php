<?php

namespace App\Filament\Resources\FeaturedProperties;

use App\Filament\Resources\FeaturedProperties\Pages\CreateFeaturedProperty;
use App\Filament\Resources\FeaturedProperties\Pages\EditFeaturedProperty;
use App\Filament\Resources\FeaturedProperties\Pages\ListFeaturedProperties;
use App\Filament\Resources\FeaturedProperties\Schemas\FeaturedPropertyForm;
use App\Filament\Resources\FeaturedProperties\Tables\FeaturedPropertiesTable;
use App\Models\FeaturedProperty;
use Filament\Forms\Components\Select;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FeaturedPropertyResource extends Resource
{
    protected static ?string $model = FeaturedProperty::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return FeaturedPropertyForm::configure($schema);
        Select::make('agent_id')
    ->label('Agent')
    ->relationship('agent', 'name')
    ->searchable()
    ->preload()
    ->required();
    }

    public static function table(Table $table): Table
    {
        return FeaturedPropertiesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFeaturedProperties::route('/'),
            'create' => CreateFeaturedProperty::route('/create'),
            'edit' => EditFeaturedProperty::route('/{record}/edit'),
        ];
    }
}
