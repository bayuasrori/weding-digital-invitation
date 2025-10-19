<?php

namespace App\Filament\Resources\WeddingParents\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class WeddingParentForm
{
    /**
     * Configure the form schema for wedding parents/guardians.
     */
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Orang Tua / Wali')
                ->columns(2)
                ->schema([
                    Select::make('wedding_partner_id')
                        ->label('Pengantin')
                        ->relationship('partner', 'full_name')
                        ->required()
                        ->searchable()
                        ->preload(),
                    Select::make('relation')
                        ->label('Relasi')
                        ->options([
                            'father' => 'Ayah',
                            'mother' => 'Ibu',
                            'guardian' => 'Wali',
                            'parent' => 'Orang Tua',
                        ])
                        ->default('parent')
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
                        ->maxLength(50),
                    Toggle::make('is_deceased')
                        ->label('Alm./Almh.')
                        ->default(false),
                ]),
            Section::make('Kontak')
                ->columns(2)
                ->schema([
                    TextInput::make('contact_phone')
                        ->label('No. Telepon')
                        ->tel()
                        ->maxLength(50),
                    TextInput::make('contact_email')
                        ->label('Email')
                        ->email()
                        ->maxLength(150),
                    TextInput::make('address_line')
                        ->label('Alamat')
                        ->columnSpanFull()
                        ->maxLength(255),
                    Textarea::make('notes')
                        ->label('Catatan')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
