<?php

namespace App\Filament\Resources\Quizzes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class QuizzesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->description(fn ($record) => $record->classRoom?->course?->name.' · '.$record->classRoom?->name)
                    ->searchable()
                    ->wrap(),
                TextColumn::make('type')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn ($record) => $record->typeLabel()),
                TextColumn::make('questions_count')
                    ->counts('questions')
                    ->label('Soal')
                    ->badge(),
                TextColumn::make('attempts_count')
                    ->counts('attempts')
                    ->label('Percobaan')
                    ->badge(),
                TextColumn::make('duration_minutes')
                    ->label('Durasi')
                    ->suffix(' menit')
                    ->placeholder('Tanpa timer')
                    ->sortable(),
                TextColumn::make('max_attempts')
                    ->label('Maks. percobaan')
                    ->sortable(),
                IconColumn::make('is_published')
                    ->label('Terbit')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Jenis')
                    ->options([
                        'quiz' => 'Quiz',
                        'pre_test' => 'Pre-test',
                        'post_test' => 'Post-test',
                        'practice' => 'Latihan',
                    ]),
                SelectFilter::make('class_id')
                    ->label('Kelas')
                    ->relationship('classRoom', 'name'),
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
