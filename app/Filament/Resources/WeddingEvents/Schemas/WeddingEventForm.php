<?php

namespace App\Filament\Resources\WeddingEvents\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class WeddingEventForm
{
    /**
     * Configure the form schema for wedding events.
     */
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Acara')
                ->columns(2)
                ->schema([
                    Select::make('wedding_id')
                        ->label('Undangan')
                        ->relationship('wedding', 'title')
                        ->required()
                        ->searchable()
                        ->preload(),
                    Select::make('venue_id')
                        ->label('Venue')
                        ->relationship('venue', 'name')
                        ->searchable()
                        ->preload()
                        ->nullable(),
                    Select::make('event_type')
                        ->label('Jenis Acara')
                        ->options([
                            'akad_nikah' => 'Akad Nikah',
                            'resepsi' => 'Resepsi',
                            'siraman' => 'Siraman',
                            'pengajian' => 'Pengajian',
                            'lainnya' => 'Lainnya',
                        ])
                        ->default('akad_nikah')
                        ->required(),
                    TextInput::make('title')
                        ->label('Judul Acara')
                        ->required()
                        ->maxLength(255),
                    DateTimePicker::make('start_at')
                        ->label('Mulai')
                        ->seconds(false)
                        ->native(false),
                    DateTimePicker::make('end_at')
                        ->label('Selesai')
                        ->seconds(false)
                        ->native(false),
                    Select::make('timezone')
                        ->label('Zona Waktu')
                        ->options([
                            'Asia/Jakarta' => 'Asia/Jakarta (WIB)',
                            'Asia/Makassar' => 'Asia/Makassar (WITA)',
                            'Asia/Jayapura' => 'Asia/Jayapura (WIT)',
                        ])
                        ->default(config('app.timezone'))
                        ->required()
                        ->searchable(),
                    TextInput::make('dress_code')
                        ->label('Dress Code')
                        ->maxLength(150),
                    TextInput::make('live_stream_url')
                        ->label('Tautan Live Streaming')
                        ->url()
                        ->maxLength(255),
                    TextInput::make('meeting_link')
                        ->label('Meeting Link / RSVP')
                        ->maxLength(255),
                    TextInput::make('display_order')
                        ->label('Urutan')
                        ->numeric()
                        ->default(1)
                        ->required()
                        ->minValue(1),
                    Toggle::make('is_primary')
                        ->label('Acara Utama')
                        ->default(false),
                ]),
            Section::make('Catatan')
                ->schema([
                    Textarea::make('notes')
                        ->label('Catatan / Informasi Tambahan')
                        ->rows(4)
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
