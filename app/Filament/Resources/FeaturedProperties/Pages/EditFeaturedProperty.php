<?php

namespace App\Filament\Resources\FeaturedProperties\Pages;

use App\Filament\Resources\FeaturedProperties\FeaturedPropertyResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFeaturedProperty extends EditRecord
{
    protected static string $resource = FeaturedPropertyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
