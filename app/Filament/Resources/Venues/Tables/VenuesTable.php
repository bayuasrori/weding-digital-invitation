<?php

namespace App\Filament\Resources\Venues\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class VenuesTable
{
    /**
     * Configure the table listing for venues.
     */
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('label')
                    ->label('Label')
                    ->badge()
                    ->toggleable(),
                TextColumn::make('city')
                    ->label('Kota')
                    ->searchable(),
                TextColumn::make('province')
                    ->label('Provinsi')
                    ->toggleable(),
                TextColumn::make('country_code')
                    ->label('Negara')
                    ->badge(),
                TextColumn::make('google_maps_url')
                    ->label('Maps')
                    ->url(fn ($record) => $record->google_maps_url)
                    ->openUrlInNewTab()
                    ->icon('heroicon-o-map')
                    ->color('primary')
                    ->toggleable(),
                TextColumn::make('contact_phone')
                    ->label('Kontak')
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->since()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('has_coordinates')
                    ->label('Koordinat')
                    ->state(fn ($record): bool => filled($record->latitude) && filled($record->longitude))
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('city')
                    ->label('Kota')
                    ->options(fn () => \App\Models\Venue::query()
                        ->whereNotNull('city')
                        ->orderBy('city')
                        ->pluck('city', 'city')
                        ->toArray()),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('name');
    }
}
