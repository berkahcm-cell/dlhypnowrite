<?php

namespace App\Filament\Resources\EventRegistrations\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class EventRegistrationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('event_id')
                    ->label('Agenda')
                    ->relationship('event', 'title')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('user_id')
                    ->label('Peserta')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'registered' => 'Terdaftar',
                        'attended' => 'Hadir',
                        'cancelled' => 'Dibatalkan',
                    ])
                    ->default('registered')
                    ->required(),
                TextInput::make('registration_code')
                    ->label('Kode tiket')
                    ->disabled()
                    ->dehydrated(false)
                    ->helperText('Dibuat otomatis saat peserta mendaftar.'),
                Textarea::make('notes')
                    ->label('Catatan')
                    ->rows(3)
                    ->columnSpanFull(),
                DateTimePicker::make('registered_at')
                    ->label('Waktu pendaftaran')
                    ->seconds(false)
                    ->default(now())
                    ->required(),
                DateTimePicker::make('attended_at')
                    ->label('Waktu kehadiran')
                    ->seconds(false),
            ]);
    }
}
