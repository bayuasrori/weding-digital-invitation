<?php

namespace App\Filament\Resources\WeddingPartners\Pages;

use App\Filament\Resources\WeddingPartners\WeddingPartnerResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditWeddingPartner extends EditRecord
{
    protected static string $resource = WeddingPartnerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
