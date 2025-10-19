<?php

namespace App\Filament\Resources\Weddings\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PartnersRelationManager extends RelationManager
{
    protected static string $relationship = 'partners';

    protected static ?string $title = 'Pengantin';

    /**
     * @return array<class-string<RelationManager>>
     */
    public function getRelationManagers(): array
    {
        return [
            PartnerParentsRelationManager::class,
        ];
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Profil Pengantin')
                ->columns(2)
                ->schema([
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
                        ->default(1)
                        ->minValue(1)
                        ->required(),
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

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('full_name')
            ->columns([
                ImageColumn::make('photo_path')
                    ->label('Foto')
                    ->circular()
                    ->size(44),
                TextColumn::make('full_name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('role')
                    ->label('Peran')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'pengantin_pria' => 'Pengantin Pria',
                        'pengantin_wanita' => 'Pengantin Wanita',
                        default => 'Pengantin',
                    }),
                TextColumn::make('profession')
                    ->label('Profesi')
                    ->toggleable()
                    ->limit(20),
                TextColumn::make('display_order')
                    ->label('Urutan')
                    ->numeric()
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah Pengantin'),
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
            ->defaultSort('display_order')
            ->paginated(false);
    }
}
