<?php

namespace App\Filament\Resources\Weddings\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ParentsRelationManager extends RelationManager
{
    protected static string $relationship = 'parents';

    protected static ?string $title = 'Orang Tua / Wali';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Orang Tua / Wali')
                ->columns(2)
                ->schema([
                    Select::make('wedding_partner_id')
                        ->label('Pengantin')
                        ->relationship('partner', 'full_name', modifyQueryUsing: fn (Builder $query) => $query
                            ->where('wedding_id', $this->getOwnerRecord()->getKey()))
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
                TextColumn::make('partner.full_name')
                    ->label('Pengantin')
                    ->searchable(),
                IconColumn::make('is_deceased')
                    ->label('Alm.')
                    ->boolean(),
                TextColumn::make('contact_phone')
                    ->label('Telepon')
                    ->toggleable(),
                TextColumn::make('contact_email')
                    ->label('Email')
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
