<?php

namespace App\Filament\Resources\ClientsTestimonies;

use App\Filament\Resources\ClientsTestimonies\Pages\CreateClientsTestimony;
use App\Filament\Resources\ClientsTestimonies\Pages\EditClientsTestimony;
use App\Filament\Resources\ClientsTestimonies\Pages\ListClientsTestimonies;
use App\Filament\Resources\ClientsTestimonies\Schemas\ClientsTestimonyForm;
use App\Filament\Resources\ClientsTestimonies\Tables\ClientsTestimoniesTable;
use App\Models\ClientsTestimony;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ClientsTestimonyResource extends Resource
{
    protected static ?string $model = ClientsTestimony::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ClientsTestimonyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ClientsTestimoniesTable::configure($table);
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
            'index' => ListClientsTestimonies::route('/'),
            'create' => CreateClientsTestimony::route('/create'),
            'edit' => EditClientsTestimony::route('/{record}/edit'),
        ];
    }
}
