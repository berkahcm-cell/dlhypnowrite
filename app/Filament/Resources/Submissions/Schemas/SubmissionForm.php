<?php

namespace App\Filament\Resources\Submissions\Schemas;

use App\Enums\SubmissionStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SubmissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('assignment_id')
                    ->label('Tugas')
                    ->relationship('assignment', 'title')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('user_id')
                    ->label('Mahasiswa')
                    ->relationship('student', 'name', modifyQueryUsing: fn ($query) => $query->where('role', 'student'))
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'submitted' => 'Dikumpulkan',
                        'reviewed' => 'Ditinjau',
                        'revision_requested' => 'Diminta revisi',
                        'resubmitted' => 'Dikumpulkan ulang',
                        'graded' => 'Dinilai',
                    ])
                    ->default('draft')
                    ->required(),
                Textarea::make('content')
                    ->label('Isi karya')
                    ->rows(10)
                    ->columnSpanFull(),
                DateTimePicker::make('submitted_at')
                    ->label('Waktu dikumpulkan'),
                TextInput::make('score')
                    ->label('Nilai')
                    ->numeric()
                    ->minValue(0),
                Textarea::make('feedback')
                    ->label('Umpan balik')
                    ->rows(4)
                    ->columnSpanFull(),
                DateTimePicker::make('graded_at')
                    ->label('Waktu dinilai'),
            ]);
    }
}
