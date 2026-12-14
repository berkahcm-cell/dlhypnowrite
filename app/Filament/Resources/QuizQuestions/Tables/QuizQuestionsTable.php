<?php

namespace App\Filament\Resources\QuizQuestions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class QuizQuestionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('quiz.title')
                    ->label('Quiz')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('question')
                    ->label('Pertanyaan')
                    ->limit(80)
                    ->searchable()
                    ->wrap(),
                TextColumn::make('type')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn ($record) => $record->typeLabel()),
                TextColumn::make('correct_answer')
                    ->label('Jawaban benar')
                    ->limit(30),
                TextColumn::make('points')
                    ->label('Poin')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('quiz_id')
                    ->label('Quiz')
                    ->relationship('quiz', 'title'),
                SelectFilter::make('type')
                    ->label('Jenis')
                    ->options([
                        'multiple_choice' => 'Pilihan ganda',
                        'true_false' => 'Benar/Salah',
                        'short_answer' => 'Jawaban singkat',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
