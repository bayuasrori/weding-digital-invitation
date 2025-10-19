<?php

namespace App\Filament\Resources\WeddingEvents\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class WeddingEventsTable
{
    /**
     * Configure the table listing for wedding events.
     */
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('wedding.title')
                    ->label('Undangan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('title')
                    ->label('Judul Acara')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('event_type')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'akad_nikah' => 'Akad Nikah',
                        'resepsi' => 'Resepsi',
                        'siraman' => 'Siraman',
                        'pengajian' => 'Pengajian',
                        default => 'Lainnya',
                    }),
                TextColumn::make('venue.name')
                    ->label('Venue')
                    ->toggleable()
                    ->placeholder('-'),
                TextColumn::make('start_at')
                    ->label('Mulai')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->placeholder('-'),
                TextColumn::make('end_at')
                    ->label('Selesai')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->placeholder('-'),
                TextColumn::make('timezone')
                    ->label('Zona')
                    ->badge(),
                TextColumn::make('dress_code')
                    ->label('Dress Code')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('live_stream_url')
                    ->label('Live Stream')
                    ->url(fn ($record) => $record->live_stream_url)
                    ->openUrlInNewTab()
                    ->icon('heroicon-o-play')
                    ->color('primary')
                    ->toggleable(),
                TextColumn::make('display_order')
                    ->label('Urutan')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_primary')
                    ->label('Utama')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('wedding_id')
                    ->label('Undangan')
                    ->relationship('wedding', 'title'),
                SelectFilter::make('event_type')
                    ->label('Jenis Acara')
                    ->options([
                        'akad_nikah' => 'Akad Nikah',
                        'resepsi' => 'Resepsi',
                        'siraman' => 'Siraman',
                        'pengajian' => 'Pengajian',
                        'lainnya' => 'Lainnya',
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
            ->defaultSort('start_at');
    }
}
