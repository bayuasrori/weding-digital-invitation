<?php

namespace App\Filament\Resources\WeddingPartners\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class WeddingPartnersTable
{
    /**
     * Configure the table listing for wedding partners.
     */
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo_path')
                    ->label('Foto')
                    ->square()
                    ->size(48)
                    ->circular(),
                TextColumn::make('full_name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('wedding.title')
                    ->label('Undangan')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('role')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'pengantin_pria' => 'Pengantin Pria',
                        'pengantin_wanita' => 'Pengantin Wanita',
                        default => 'Pengantin',
                    }),
                TextColumn::make('profession')
                    ->label('Profesi')
                    ->limit(20)
                    ->toggleable(),
                TextColumn::make('instagram_username')
                    ->label('Instagram')
                    ->prefix('@')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('display_order')
                    ->label('Urutan')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->since()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('wedding_id')
                    ->label('Undangan')
                    ->relationship('wedding', 'title'),
                SelectFilter::make('role')
                    ->options([
                        'pengantin_pria' => 'Pengantin Pria',
                        'pengantin_wanita' => 'Pengantin Wanita',
                        'pengantin' => 'Pengantin',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('display_order');
    }
}
