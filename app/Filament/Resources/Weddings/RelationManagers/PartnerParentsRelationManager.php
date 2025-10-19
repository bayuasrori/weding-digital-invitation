<?php

namespace App\Filament\Resources\Weddings\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PartnerParentsRelationManager extends RelationManager
{
    protected static string $relationship = 'parents';

    protected static ?string $title = 'Orang Tua / Wali';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Orang Tua / Wali')
                ->columns(2)
                ->schema([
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
                    TextInput::make('relation')
                        ->label('Relasi')
                        ->maxLength(50)
                        ->default('parent')
                        ->helperText('Misalnya: Ayah, Ibu, Wali.'),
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

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('full_name')
            ->columns([
                TextColumn::make('full_name')
                    ->label('Nama')
                    ->searchable(),
                TextColumn::make('relation')
                    ->label('Relasi')
                    ->badge(),
                IconColumn::make('is_deceased')
                    ->label('Alm.')
                    ->boolean(),
                TextColumn::make('contact_phone')
                    ->label('Telepon')
                    ->toggleable(),
                TextColumn::make('contact_email')
                    ->label('Email')
                    ->toggleable(),
                TextColumn::make('notes')
                    ->label('Catatan')
                    ->limit(30)
                    ->toggleable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah Orang Tua / Wali'),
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
            ->paginated(false);
    }
}
