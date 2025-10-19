<?php

namespace App\Filament\Resources\WeddingParents\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class WeddingParentsTable
{
    /**
     * Configure the table listing for parents/guardians.
     */
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('partner.full_name')
                    ->label('Pengantin')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('relation')
                    ->label('Relasi')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'father' => 'Ayah',
                        'mother' => 'Ibu',
                        'guardian' => 'Wali',
                        default => 'Orang Tua',
                    }),
                TextColumn::make('full_name')
                    ->label('Nama Orang Tua')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('contact_phone')
                    ->label('Kontak')
                    ->toggleable(),
                TextColumn::make('contact_email')
                    ->label('Email')
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_deceased')
                    ->label('Wafat')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->since()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('wedding_partner_id')
                    ->label('Pengantin')
                    ->relationship('partner', 'full_name'),
                SelectFilter::make('relation')
                    ->options([
                        'father' => 'Ayah',
                        'mother' => 'Ibu',
                        'guardian' => 'Wali',
                        'parent' => 'Orang Tua',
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
            ->defaultSort('partner.full_name');
    }
}
