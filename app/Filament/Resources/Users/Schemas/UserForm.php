<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama lengkap')
                    ->required()
                    ->maxLength(120),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('password')
                    ->label('Kata sandi')
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation) => $operation === 'create')
                    ->dehydrated(fn (?string $state) => filled($state))
                    ->dehydrateStateUsing(fn (?string $state) => Hash::make((string) $state))
                    ->helperText(fn (string $operation) => $operation === 'edit' ? 'Biarkan kosong jika tidak ingin mengubah kata sandi.' : null),
                Select::make('role')
                    ->label('Peran')
                    ->options([
                        'lecturer' => 'Dosen',
                        'student' => 'Mahasiswa',
                        'admin' => 'Administrator',
                    ])
                    ->default('student')
                    ->required(),
                TextInput::make('identifier')
                    ->label('NIM / NIDN')
                    ->maxLength(50),
                TextInput::make('phone')
                    ->label('Telepon')
                    ->tel(),
                TextInput::make('program')
                    ->label('Program studi')
                    ->maxLength(120),
                Textarea::make('bio')
                    ->label('Bio')
                    ->rows(3)
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->label('Akun aktif')
                    ->default(true),
            ]);
    }
}
