<?php

namespace App\Filament\Resources\WeddingParents\Pages;

use App\Filament\Resources\WeddingParents\WeddingParentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWeddingParents extends ListRecords
{
    protected static string $resource = WeddingParentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
