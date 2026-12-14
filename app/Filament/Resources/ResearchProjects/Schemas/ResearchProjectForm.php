<?php

namespace App\Filament\Resources\ResearchProjects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ResearchProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->label('Kode proyek')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->default(fn () => 'RISET-'.now()->format('Y').'-'.str_pad((string) (rand(1, 999)), 3, '0', STR_PAD_LEFT)),
                TextInput::make('title')
                    ->label('Judul proyek')
                    ->required()
                    ->columnSpanFull(),
                Select::make('leader_id')
                    ->label('Ketua penelitian')
                    ->relationship('leader', 'name', modifyQueryUsing: fn ($query) => $query->whereIn('role', ['lecturer', 'admin']))
                    ->searchable()
                    ->preload()
                    ->default(fn () => auth()->id())
                    ->required(),
                TextInput::make('field')
                    ->label('Bidang ilmu'),
                Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(4)
                    ->columnSpanFull(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'planning' => 'Planning',
                        'proposed' => 'Proposed',
                        'approved' => 'Approved',
                        'in_progress' => 'In progress',
                        'review' => 'Review',
                        'completed' => 'Completed',
                        'archived' => 'Archived',
                    ])
                    ->default('planning')
                    ->required(),
                TextInput::make('progress')
                    ->label('Progres (%)')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->default(0),
                DatePicker::make('start_date')
                    ->label('Tanggal mulai'),
                DatePicker::make('end_date')
                    ->label('Target selesai'),
                TextInput::make('funding_source')
                    ->label('Sumber dana'),
                TextInput::make('budget')
                    ->label('Anggaran')
                    ->numeric()
                    ->prefix('Rp'),
            ]);
    }
}
