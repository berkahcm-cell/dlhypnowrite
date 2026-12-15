<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul agenda')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (?string $state, callable $set) => $set('slug', Str::slug((string) $state)))
                    ->columnSpanFull(),
                TextInput::make('slug')
                    ->label('Slug URL')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->helperText('Dibuat otomatis dari judul; dapat disesuaikan.'),
                Select::make('type')
                    ->label('Jenis agenda')
                    ->options([
                        'workshop' => 'Workshop',
                        'seminar' => 'Seminar',
                    ])
                    ->default('seminar')
                    ->required(),
                Select::make('mode')
                    ->label('Mode pelaksanaan')
                    ->options([
                        'offline' => 'Offline',
                        'online' => 'Online',
                        'hybrid' => 'Hybrid',
                    ])
                    ->default('offline')
                    ->required(),
                TextInput::make('speaker')
                    ->label('Narasumber')
                    ->maxLength(255),
                TextInput::make('speaker_affiliation')
                    ->label('Afiliasi narasumber')
                    ->maxLength(255),
                Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(5)
                    ->columnSpanFull(),
                DateTimePicker::make('starts_at')
                    ->label('Mulai')
                    ->required()
                    ->seconds(false),
                DateTimePicker::make('ends_at')
                    ->label('Selesai')
                    ->required()
                    ->seconds(false),
                DateTimePicker::make('registration_deadline')
                    ->label('Batas pendaftaran')
                    ->seconds(false)
                    ->helperText('Kosongkan untuk memakai waktu mulai agenda.'),
                TextInput::make('capacity')
                    ->label('Kapasitas peserta')
                    ->numeric()
                    ->minValue(1)
                    ->helperText('Kosongkan untuk tanpa batas kuota.'),
                TextInput::make('location')
                    ->label('Lokasi (offline/hybrid)')
                    ->maxLength(255),
                TextInput::make('meeting_url')
                    ->label('Tautan meeting (online/hybrid)')
                    ->url()
                    ->maxLength(2048)
                    ->helperText('Hanya ditampilkan kepada peserta terdaftar dan pengelola.'),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Terbit',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ])
                    ->default('draft')
                    ->required(),
                FileUpload::make('poster_path')
                    ->label('Poster agenda')
                    ->image()
                    ->disk('public')
                    ->directory('events')
                    ->maxSize(4096)
                    ->helperText('JPG, PNG, atau WebP. Maksimal 4 MB.')
                    ->columnSpanFull(),
                Hidden::make('created_by')
                    ->default(fn () => auth()->id()),
            ]);
    }
}
