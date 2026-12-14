<?php

namespace App\Filament\Resources\Assignments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('class_id')
                    ->label('Kelas')
                    ->relationship('classRoom', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Hidden::make('created_by')
                    ->default(fn () => auth()->id()),
                TextInput::make('title')
                    ->label('Judul tugas')
                    ->required()
                    ->maxLength(255),
                RichEditor::make('instructions')
                    ->label('Instruksi')
                    ->required()
                    ->columnSpanFull(),
                Select::make('type')
                    ->label('Jenis tugas')
                    ->options([
                        'essay' => 'Esai',
                        'creative_writing' => 'Menulis kreatif',
                        'reflection' => 'Refleksi',
                        'research' => 'Penelitian',
                    ])
                    ->default('essay')
                    ->required(),
                DateTimePicker::make('due_at')
                    ->label('Batas waktu')
                    ->required(),
                TextInput::make('max_score')
                    ->label('Nilai maksimal')
                    ->numeric()
                    ->default(100)
                    ->required(),
                Toggle::make('allow_late')
                    ->label('Izinkan keterlambatan'),
                Toggle::make('is_published')
                    ->label('Terbitkan tugas')
                    ->default(true),
            ]);
    }
}
