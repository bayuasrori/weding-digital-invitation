<?php

namespace App\Filament\Resources\WeddingParents\Pages;

use App\Filament\Resources\WeddingParents\WeddingParentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditWeddingParent extends EditRecord
{
    protected static string $resource = WeddingParentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
