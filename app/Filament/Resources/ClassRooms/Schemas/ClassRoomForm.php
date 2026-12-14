<?php

namespace App\Filament\Resources\ClassRooms\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ClassRoomForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('course_id')
                    ->label('Mata kuliah')
                    ->relationship('course', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('academic_year_id')
                    ->label('Tahun akademik')
                    ->relationship('academicYear', 'name'),
                Select::make('lecturer_id')
                    ->label('Dosen')
                    ->relationship('lecturer', 'name', modifyQueryUsing: fn ($query) => $query->where('role', 'lecturer'))
                    ->searchable()
                    ->preload()
                    ->default(fn () => auth()->id())
                    ->required(),
                TextInput::make('name')
                    ->label('Nama kelas')
                    ->required(),
                TextInput::make('code')
                    ->label('Kode kelas')
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('schedule'),
                TextInput::make('room'),
                TextInput::make('enrollment_code')
                    ->label('Kode enrollment')
                    ->required()
                    ->unique(ignoreRecord: true),
                Toggle::make('is_active')
                    ->label('Kelas aktif')
                    ->default(true),
            ]);
    }
}
