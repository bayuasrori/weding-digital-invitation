<?php

namespace App\Filament\Resources\Weddings\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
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

class EventsRelationManager extends RelationManager
{
    protected static string $relationship = 'events';

    protected static ?string $title = 'Acara';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Acara')
                ->columns(2)
                ->schema([
                    TextInput::make('title')
                        ->label('Judul Acara')
                        ->required()
                        ->maxLength(255),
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
                    Select::make('venue_id')
                        ->label('Venue')
                        ->relationship('venue', 'name')
                        ->searchable()
                        ->preload()
                        ->nullable()
                        ->createOptionForm($this->getVenueOptionFormSchema())
                        ->editOptionForm($this->getVenueOptionFormSchema())
                        ->helperText('Pilih venue yang tersedia atau buat baru langsung di sini.'),
                    DateTimePicker::make('start_at')
                        ->label('Mulai')
                        ->seconds(false)
                        ->native(false)
                        ->required(),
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
                        ->minValue(1)
                        ->default(1)
                        ->required(),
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

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('title')
                    ->label('Acara')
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
                    ->placeholder('-')
                    ->toggleable(),
                TextColumn::make('start_at')
                    ->label('Mulai')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('end_at')
                    ->label('Selesai')
                    ->dateTime('d M Y H:i')
                    ->toggleable(),
                IconColumn::make('is_primary')
                    ->label('Utama')
                    ->boolean(),
                TextColumn::make('display_order')
                    ->label('Urutan')
                    ->numeric()
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah Acara'),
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

    /**
     * @return array<int, \Filament\Forms\Components\Component>
     */
    protected function getVenueOptionFormSchema(): array
    {
        return [
            TextInput::make('name')
                ->label('Nama Lokasi')
                ->required()
                ->maxLength(255),
            TextInput::make('label')
                ->label('Label Tampilan')
                ->maxLength(150),
            TextInput::make('address_line1')
                ->label('Alamat')
                ->required()
                ->maxLength(255),
            TextInput::make('address_line2')
                ->label('Detail Alamat')
                ->maxLength(255),
            TextInput::make('city')
                ->label('Kota / Kabupaten')
                ->maxLength(150),
            TextInput::make('province')
                ->label('Provinsi')
                ->maxLength(150),
            TextInput::make('google_maps_url')
                ->label('Google Maps URL')
                ->url()
                ->maxLength(255),
            TextInput::make('contact_phone')
                ->label('Kontak Telepon')
                ->tel()
                ->maxLength(50),
            TextInput::make('contact_email')
                ->label('Kontak Email')
                ->email()
                ->maxLength(150),
            Textarea::make('notes')
                ->label('Catatan Venue')
                ->rows(3),
        ];
    }
}
