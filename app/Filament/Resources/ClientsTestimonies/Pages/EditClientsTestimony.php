<?php

namespace App\Filament\Resources\ClientsTestimonies\Pages;

use App\Filament\Resources\ClientsTestimonies\ClientsTestimonyResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditClientsTestimony extends EditRecord
{
    protected static string $resource = ClientsTestimonyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
