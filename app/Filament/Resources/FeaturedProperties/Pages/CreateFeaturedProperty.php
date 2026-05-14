<?php

namespace App\Filament\Resources\FeaturedProperties\Pages;

use App\Filament\Resources\FeaturedProperties\FeaturedPropertyResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFeaturedProperty extends CreateRecord
{
    protected static string $resource = FeaturedPropertyResource::class;
}
