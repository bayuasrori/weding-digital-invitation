<?php

namespace App\Filament\Resources\WeddingPartners;

use App\Filament\Resources\WeddingPartners\Pages\CreateWeddingPartner;
use App\Filament\Resources\WeddingPartners\Pages\EditWeddingPartner;
use App\Filament\Resources\WeddingPartners\Pages\ListWeddingPartners;
use App\Filament\Resources\WeddingPartners\Schemas\WeddingPartnerForm;
use App\Filament\Resources\WeddingPartners\Tables\WeddingPartnersTable;
use App\Models\WeddingPartner;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class WeddingPartnerResource extends Resource
{
    protected static ?string $model = WeddingPartner::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|UnitEnum|null $navigationGroup = 'Undangan Digital';

    protected static ?string $navigationLabel = 'Pengantin';

    protected static ?string $modelLabel = 'Pengantin';

    protected static ?string $pluralModelLabel = 'Pengantin';

    public static function form(Schema $schema): Schema
    {
        return WeddingPartnerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WeddingPartnersTable::configure($table);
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
            'index' => ListWeddingPartners::route('/'),
            'create' => CreateWeddingPartner::route('/create'),
            'edit' => EditWeddingPartner::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count() ? (string) static::getModel()::count() : null;
    }
}
