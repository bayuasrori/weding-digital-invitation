<?php

namespace App\Filament\Resources\Weddings\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StoriesRelationManager extends RelationManager
{
    protected static string $relationship = 'stories';

    protected static ?string $title = 'Cerita Hubungan';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Detail Cerita')
                ->columns(2)
                ->schema([
                    TextInput::make('title')
                        ->label('Judul')
                        ->required()
                        ->maxLength(255),
                    DateTimePicker::make('happened_at')
                        ->label('Waktu Kejadian')
                        ->seconds(false)
                        ->native(false)
                        ->helperText('Gunakan waktu perkiraan jika tanggal pastinya tidak diingat.')
                        ->required(),
                    TextInput::make('display_order')
                        ->label('Urutan')
                        ->numeric()
                        ->minValue(1)
                        ->default(1)
                        ->required(),
                    RichEditor::make('description')
                        ->label('Cerita')
                        ->columnSpanFull()
                        ->toolbarButtons([
                            'bold',
                            'italic',
                            'bulletList',
                            'orderedList',
                            'link',
                        ])
                        ->nullable(),
                ]),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('happened_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('description')
                    ->label('Cerita')
                    ->limit(50)
                    ->toggleable(),
                TextColumn::make('display_order')
                    ->label('Urutan')
                    ->numeric()
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah Cerita'),
            ])
            ->actions([
                EditAction::make()
                    ->label('Edit'),
                DeleteAction::make()
                    ->label('Hapus'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort(fn (Builder $query, string $direction) => $query
                ->orderBy('happened_at', $direction)
                ->orderBy('display_order'))
            ->paginated(false);
    }
}
