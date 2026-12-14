<?php

namespace App\Filament\Resources\ResearchIdeas\Schemas;

use App\Enums\ResearchIdeaStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ResearchIdeaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('user_id')
                    ->default(fn () => auth()->id()),
                TextInput::make('title')
                    ->label('Judul ide')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('field')
                    ->label('Bidang ilmu'),
                TextInput::make('keywords')
                    ->label('Kata kunci'),
                Textarea::make('background')
                    ->label('Latar belakang')
                    ->rows(4)
                    ->columnSpanFull(),
                Textarea::make('problem')
                    ->label('Identifikasi masalah')
                    ->rows(4)
                    ->columnSpanFull(),
                Textarea::make('objective')
                    ->label('Tujuan')
                    ->rows(3),
                Textarea::make('novelty')
                    ->label('Novelty')
                    ->rows(3),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'submitted' => 'Diajukan',
                        'reviewed' => 'Ditinjau',
                        'approved' => 'Disetujui',
                        'developed' => 'Dikembangkan',
                        'archived' => 'Diarsipkan',
                    ])
                    ->default('submitted')
                    ->required(),
                Textarea::make('review_notes')
                    ->label('Catatan review')
                    ->rows(3)
                    ->columnSpanFull(),
                Hidden::make('reviewed_by'),
                DateTimePicker::make('reviewed_at'),
            ]);
    }
}
