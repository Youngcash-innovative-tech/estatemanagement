<?php

namespace App\Filament\Resources\FeaturedProperties\Pages;

use App\Filament\Resources\FeaturedProperties\FeaturedPropertyResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFeaturedProperties extends ListRecords
{
    protected static string $resource = FeaturedPropertyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
