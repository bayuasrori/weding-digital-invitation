<?php

namespace App\Filament\Resources\WeddingPartners\Pages;

use App\Filament\Resources\WeddingPartners\WeddingPartnerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWeddingPartners extends ListRecords
{
    protected static string $resource = WeddingPartnerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
