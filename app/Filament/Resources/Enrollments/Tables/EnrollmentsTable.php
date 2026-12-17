<?php

namespace App\Filament\Resources\Enrollments\Tables;

use App\Models\Enrollment;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EnrollmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('enrolled_at', 'desc')
            ->columns([
                TextColumn::make('classRoom.course.name')
                    ->label('Mata kuliah')
                    ->description(fn (Enrollment $record) => $record->classRoom?->name)
                    ->searchable()
                    ->wrap(),
                TextColumn::make('user.name')
                    ->label('Mahasiswa')
                    ->description(fn (Enrollment $record) => $record->user?->identifier ?? $record->user?->email)
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (Enrollment $record) => $record->status === 'active' ? 'Aktif' : ucfirst($record->status))
                    ->color(fn (Enrollment $record) => $record->status === 'active' ? 'success' : 'gray'),
                TextColumn::make('enrolled_at')
                    ->label('Terdaftar')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('class_id')
                    ->label('Kelas')
                    ->relationship('classRoom', 'name'),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(['active' => 'Aktif', 'inactive' => 'Nonaktif']),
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
