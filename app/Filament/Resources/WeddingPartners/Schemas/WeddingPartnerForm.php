<?php

namespace App\Filament\Resources\WeddingPartners\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class WeddingPartnerForm
{
    /**
     * Configure the form schema for wedding partners (pengantin).
     */
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Profil Pengantin')
                ->columns(2)
                ->schema([
                    Select::make('wedding_id')
                        ->label('Undangan')
                        ->relationship('wedding', 'title')
                        ->required()
                        ->searchable()
                        ->preload(),
                    Select::make('role')
                        ->label('Peran')
                        ->options([
                            'pengantin_pria' => 'Pengantin Pria',
                            'pengantin_wanita' => 'Pengantin Wanita',
                            'pengantin' => 'Pengantin (Umum)',
                        ])
                        ->default('pengantin_pria')
                        ->required(),
                    TextInput::make('full_name')
                        ->label('Nama Lengkap')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('nickname')
                        ->label('Nama Panggilan')
                        ->maxLength(100),
                    TextInput::make('honorific')
                        ->label('Sapaan')
                        ->maxLength(100),
                    Select::make('gender')
                        ->label('Jenis Kelamin')
                        ->options([
                            'male' => 'Laki-laki',
                            'female' => 'Perempuan',
                        ])
                        ->nullable(),
                    TextInput::make('profession')
                        ->label('Profesi')
                        ->maxLength(150),
                    TextInput::make('display_order')
                        ->label('Urutan Tampil')
                        ->numeric()
                        ->required()
                        ->default(1)
                        ->minValue(1),
                ]),
            Section::make('Detail & Media')
                ->columns(2)
                ->schema([
                    FileUpload::make('photo_path')
                        ->label('Foto Pengantin')
                        ->image()
                        ->directory('weddings/partners')
                        ->imageEditor()
                        ->maxSize(4096),
                    Textarea::make('bio')
                        ->label('Biografi Singkat')
                        ->rows(4)
                        ->columnSpanFull(),
                ]),
            Section::make('Media Sosial & Kontak')
                ->columns(2)
                ->schema([
                    TextInput::make('instagram_username')
                        ->label('Instagram')
                        ->prefix('@')
                        ->maxLength(100),
                    TextInput::make('facebook_url')
                        ->label('Facebook URL')
                        ->url()
                        ->maxLength(255),
                    TextInput::make('twitter_username')
                        ->label('X / Twitter')
                        ->prefix('@')
                        ->maxLength(100),
                ]),
        ]);
    }
}
