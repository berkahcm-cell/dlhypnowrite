<?php

namespace App\Filament\Resources\EventRegistrations\Tables;

use App\Models\EventRegistration;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EventRegistrationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('registered_at', 'desc')
            ->columns([
                TextColumn::make('event.title')
                    ->label('Agenda')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('Peserta')
                    ->description(fn (EventRegistration $record) => $record->user?->email)
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (EventRegistration $record) => $record->statusLabel())
                    ->color(fn (EventRegistration $record) => $record->statusBadge()),
                TextColumn::make('registration_code')
                    ->label('Kode tiket')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('registered_at')
                    ->label('Mendaftar')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('attended_at')
                    ->label('Hadir')
                    ->dateTime()
                    ->placeholder('—')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('event_id')
                    ->label('Agenda')
                    ->relationship('event', 'title'),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'registered' => 'Terdaftar',
                        'attended' => 'Hadir',
                        'cancelled' => 'Dibatalkan',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('markAttended')
                    ->label('Tandai hadir')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (EventRegistration $record) => $record->status === 'registered')
                    ->requiresConfirmation()
                    ->action(fn (EventRegistration $record) => $record->update([
                        'status' => 'attended',
                        'attended_at' => now(),
                    ])),
                Action::make('cancelRegistration')
                    ->label('Batalkan')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (EventRegistration $record) => $record->isActive())
                    ->requiresConfirmation()
                    ->action(fn (EventRegistration $record) => $record->update([
                        'status' => 'cancelled',
                        'attended_at' => null,
                    ])),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
