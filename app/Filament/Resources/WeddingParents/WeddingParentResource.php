<?php

namespace App\Filament\Resources\WeddingParents;

use App\Filament\Resources\WeddingParents\Pages\CreateWeddingParent;
use App\Filament\Resources\WeddingParents\Pages\EditWeddingParent;
use App\Filament\Resources\WeddingParents\Pages\ListWeddingParents;
use App\Filament\Resources\WeddingParents\Schemas\WeddingParentForm;
use App\Filament\Resources\WeddingParents\Tables\WeddingParentsTable;
use App\Models\WeddingParent;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class WeddingParentResource extends Resource
{
    protected static ?string $model = WeddingParent::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static string|UnitEnum|null $navigationGroup = 'Undangan Digital';

    protected static ?string $navigationLabel = 'Orang Tua / Wali';

    protected static ?string $modelLabel = 'Orang Tua';

    protected static ?string $pluralModelLabel = 'Orang Tua / Wali';

    public static function form(Schema $schema): Schema
    {
        return WeddingParentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WeddingParentsTable::configure($table);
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
            'index' => ListWeddingParents::route('/'),
            'create' => CreateWeddingParent::route('/create'),
            'edit' => EditWeddingParent::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count() ? (string) static::getModel()::count() : null;
    }
}
