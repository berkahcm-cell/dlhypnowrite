<?php

namespace App\Filament\Resources\QuizQuestions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class QuizQuestionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('quiz_id')
                    ->label('Quiz')
                    ->relationship('quiz', 'title')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('type')
                    ->label('Jenis soal')
                    ->options([
                        'multiple_choice' => 'Pilihan ganda',
                        'true_false' => 'Benar/Salah',
                        'short_answer' => 'Jawaban singkat',
                    ])
                    ->default('multiple_choice')
                    ->required(),
                Textarea::make('question')
                    ->label('Pertanyaan')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                TagsInput::make('options')
                    ->label('Opsi jawaban (khusus pilihan ganda)')
                    ->helperText('Tambahkan opsi sesuai urutan. Opsi pertama = indeks 0, kedua = 1, dst.')
                    ->columnSpanFull(),
                TextInput::make('correct_answer')
                    ->label('Jawaban benar')
                    ->helperText('Pilihan ganda: indeks opsi (0, 1, 2, …). Benar/Salah: true atau false. Jawaban singkat: pisahkan alternatif dengan |.')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('points')
                    ->label('Poin')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->default(1),
                TextInput::make('sort_order')
                    ->label('Urutan')
                    ->required()
                    ->numeric()
                    ->default(0),
                Textarea::make('explanation')
                    ->label('Pembahasan')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
