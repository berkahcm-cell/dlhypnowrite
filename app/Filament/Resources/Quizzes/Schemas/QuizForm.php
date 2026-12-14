<?php

namespace App\Filament\Resources\Quizzes\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class QuizForm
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
                    ->label('Judul quiz')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->label('Deskripsi / instruksi')
                    ->rows(3)
                    ->columnSpanFull(),
                Select::make('type')
                    ->label('Jenis evaluasi')
                    ->options([
                        'quiz' => 'Quiz',
                        'pre_test' => 'Pre-test',
                        'post_test' => 'Post-test',
                        'practice' => 'Latihan',
                    ])
                    ->default('quiz')
                    ->required(),
                TextInput::make('duration_minutes')
                    ->label('Durasi (menit)')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(240)
                    ->helperText('Kosongkan untuk tanpa timer.'),
                TextInput::make('max_attempts')
                    ->label('Maksimal percobaan')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(10)
                    ->default(1)
                    ->required(),
                Toggle::make('is_published')
                    ->label('Terbitkan quiz')
                    ->default(false),
                DateTimePicker::make('starts_at')
                    ->label('Mulai tersedia'),
                DateTimePicker::make('ends_at')
                    ->label('Batas waktu tersedia')
                    ->after('starts_at'),
            ]);
    }
}
