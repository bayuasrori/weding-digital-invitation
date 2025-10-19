<?php

namespace App\Filament\Resources\Venues\Schemas;

use App\Models\Venue;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VenueForm
{
    /**
     * Configure the form schema for venues / lokasi acara.
     */
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identitas Lokasi')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label('Nama Lokasi')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('label')
                        ->label('Label Tampilan')
                        ->maxLength(150),
                    TextInput::make('slug')
                        ->label('Slug')
                        ->maxLength(255)
                        ->unique(Venue::class, 'slug', ignoreRecord: true)
                        ->helperText('Opsional, untuk URL venue atau referensi internal.'),
                ]),
            Section::make('Alamat')
                ->columns(2)
                ->schema([
                    TextInput::make('address_line1')
                        ->label('Alamat')
                        ->required()
                        ->columnSpanFull()
                        ->maxLength(255),
                    TextInput::make('address_line2')
                        ->label('Detail Alamat')
                        ->columnSpanFull()
                        ->maxLength(255),
                    TextInput::make('district')
                        ->label('Kecamatan')
                        ->maxLength(150),
                    TextInput::make('city')
                        ->label('Kota / Kabupaten')
                        ->maxLength(150),
                    TextInput::make('province')
                        ->label('Provinsi')
                        ->maxLength(150),
                    TextInput::make('postal_code')
                        ->label('Kode Pos')
                        ->maxLength(20),
                    TextInput::make('country_code')
                        ->label('Kode Negara')
                        ->maxLength(2)
                        ->default('ID'),
                ]),
            Section::make('Koordinat & Pranala')
                ->columns(2)
                ->schema([
                    TextInput::make('latitude')
                        ->label('Latitude')
                        ->numeric()
                        ->step(0.000001)
                        ->rule('between:-90,90'),
                    TextInput::make('longitude')
                        ->label('Longitude')
                        ->numeric()
                        ->step(0.000001)
                        ->rule('between:-180,180'),
                    TextInput::make('google_maps_url')
                        ->label('Google Maps URL')
                        ->url()
                        ->columnSpanFull()
                        ->maxLength(255),
                    TextInput::make('plus_code')
                        ->label('Plus Code')
                        ->maxLength(100),
                ]),
            Section::make('Kontak & Catatan')
                ->columns(2)
                ->schema([
                    TextInput::make('contact_phone')
                        ->label('Kontak Telepon')
                        ->tel()
                        ->maxLength(50),
                    TextInput::make('contact_email')
                        ->label('Email')
                        ->email()
                        ->maxLength(150),
                    Textarea::make('notes')
                        ->label('Catatan Tambahan')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
