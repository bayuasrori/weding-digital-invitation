<?php

namespace App\Filament\Resources\Weddings\Schemas;

use App\Models\Wedding;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class WeddingForm
{
    /**
     * Configure the form schema for creating or editing a wedding invitation.
     */
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Umum')
                ->columns(2)
                ->schema([
                    Select::make('user_id')
                        ->label('Owner')
                        ->relationship('owner', 'name')
                        ->searchable()
                        ->preload()
                        ->nullable()
                        ->helperText('Optional: hubungkan undangan dengan pengguna admin.'),
                    TextInput::make('title')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('slug')
                        ->required()
                        ->unique(Wedding::class, 'slug', ignoreRecord: true)
                        ->maxLength(255)
                        ->helperText('Digunakan sebagai URL undangan, mis. andi-siti-2025.'),
                    TextInput::make('tagline')
                        ->maxLength(255),
                    DatePicker::make('wedding_date')
                        ->label('Tanggal Pernikahan')
                        ->native(false),
                    Select::make('timezone')
                        ->label('Zona Waktu')
                        ->options([
                            'Asia/Jakarta' => 'Asia/Jakarta (WIB)',
                            'Asia/Makassar' => 'Asia/Makassar (WITA)',
                            'Asia/Jayapura' => 'Asia/Jayapura (WIT)',
                        ])
                        ->default(config('app.timezone'))
                        ->searchable()
                        ->required(),
                ]),
            Section::make('Branding & Media')
                ->columns(2)
                ->schema([
                    ColorPicker::make('primary_color')
                        ->label('Warna Primer'),
                    ColorPicker::make('secondary_color')
                        ->label('Warna Sekunder'),
                    FileUpload::make('hero_image_path')
                        ->label('Foto Sampul')
                        ->image()
                        ->directory('weddings/hero')
                        ->imageEditor()
                        ->maxSize(4096),
                    FileUpload::make('audio_track_path')
                        ->label('Audio Latar')
                        ->directory('weddings/audio')
                        ->acceptedFileTypes(['audio/mpeg', 'audio/mp3', 'audio/wav', 'audio/x-m4a'])
                        ->maxSize(8192),
                ]),
            Section::make('Pesan Pembuka')
                ->schema([
                    RichEditor::make('welcome_message')
                        ->label('Pesan Sambutan')
                        ->columnSpanFull()
                        ->toolbarButtons([
                            'bold',
                            'italic',
                            'bulletList',
                            'orderedList',
                            'link',
                        ]),
                ]),
        ]);
    }
}
