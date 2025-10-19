<?php

namespace App\Filament\Resources\Weddings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class WeddingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Undangan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->copyable()
                    ->copyMessage('Slug disalin')
                    ->searchable(),
                TextColumn::make('owner.name')
                    ->label('Owner')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('wedding_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable()
                    ->placeholder('-'),
                TextColumn::make('timezone')
                    ->badge()
                    ->color('gray'),
                ColorColumn::make('primary_color')
                    ->label('Primer')
                    ->copyable(),
                ColorColumn::make('secondary_color')
                    ->label('Sekunder')
                    ->copyable(),
                ImageColumn::make('hero_image_path')
                    ->label('Hero')
                    ->circular()
                    ->size(40),
                TextColumn::make('partners_count')
                    ->counts('partners')
                    ->label('Jumlah Pengantin'),
                TextColumn::make('events_count')
                    ->counts('events')
                    ->label('Jumlah Acara'),
                TextColumn::make('created_at')
                    ->since()
                    ->label('Dibuat'),
            ])
            ->filters([
                SelectFilter::make('timezone')
                    ->options([
                        'Asia/Jakarta' => 'Asia/Jakarta (WIB)',
                        'Asia/Makassar' => 'Asia/Makassar (WITA)',
                        'Asia/Jayapura' => 'Asia/Jayapura (WIT)',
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
            ->defaultSort('wedding_date');
    }
}
