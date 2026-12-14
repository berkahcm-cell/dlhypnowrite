<?php

namespace App\Filament\Resources\ActivityLogs;

use App\Filament\Resources\ActivityLogs\Pages\ListActivityLogs;
use App\Models\ActivityLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ActivityLogResource extends Resource
{
    protected static ?string $model = ActivityLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static string|\UnitEnum|null $navigationGroup = 'Sistem';

    protected static ?string $navigationLabel = 'Audit Log';

    protected static ?string $modelLabel = 'aktivitas';

    protected static ?string $pluralModelLabel = 'log audit';

    protected static ?int $navigationSort = 2;

    public static function table(Table $table): Table
    {
        $events = [
            'login' => 'Login',
            'logout' => 'Logout',
            'login.failed' => 'Login gagal',
            'submission.submitted' => 'Tugas dikumpulkan',
            'submission.graded' => 'Tugas dinilai',
            'quiz.submitted' => 'Quiz dikerjakan',
            'idea.created' => 'Ide dibuat',
            'idea.reviewed' => 'Ide direview',
            'proposal.created' => 'Proposal dibuat',
            'proposal.reviewed' => 'Proposal direview',
        ];

        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Pengguna')
                    ->placeholder('Sistem / tamu')
                    ->searchable(),
                TextColumn::make('event')
                    ->label('Peristiwa')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => $events[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'login.failed' => 'danger',
                        'login', 'logout' => 'gray',
                        'submission.graded', 'idea.reviewed', 'proposal.reviewed' => 'success',
                        default => 'primary',
                    }),
                TextColumn::make('description')
                    ->label('Deskripsi')
                    ->limit(90)
                    ->wrap()
                    ->searchable(),
                TextColumn::make('subject_type')
                    ->label('Objek')
                    ->formatStateUsing(fn (?string $state) => $state ? class_basename($state) : '—')
                    ->toggleable(),
                TextColumn::make('ip_address')
                    ->label('Alamat IP')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('event')
                    ->label('Peristiwa')
                    ->options($events),
                SelectFilter::make('user_id')
                    ->label('Pengguna')
                    ->relationship('user', 'name'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivityLogs::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }
}
