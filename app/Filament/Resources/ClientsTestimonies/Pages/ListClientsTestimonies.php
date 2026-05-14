<?php

namespace App\Filament\Resources\ClientsTestimonies\Pages;

use App\Filament\Resources\ClientsTestimonies\ClientsTestimonyResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListClientsTestimonies extends ListRecords
{
    protected static string $resource = ClientsTestimonyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
