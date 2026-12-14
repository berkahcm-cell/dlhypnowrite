<?php

namespace App\Filament\Resources\ResearchPublications\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ResearchPublicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('user_id')
                    ->default(fn () => auth()->id()),
                TextInput::make('title')
                    ->label('Judul')
                    ->required()
                    ->columnSpanFull(),
                Select::make('type')
                    ->label('Jenis')
                    ->options([
                        'journal' => 'Artikel jurnal',
                        'proceeding' => 'Prosiding',
                        'book' => 'Buku',
                        'book_chapter' => 'Book chapter',
                        'report' => 'Laporan penelitian',
                        'manuscript' => 'Manuskrip',
                    ])
                    ->default('journal')
                    ->required(),
                TextInput::make('authors')
                    ->label('Penulis'),
                TextInput::make('journal')
                    ->label('Jurnal / penerbit'),
                TextInput::make('doi')
                    ->label('DOI'),
                TextInput::make('keywords')
                    ->label('Kata kunci'),
                Textarea::make('abstract')
                    ->label('Abstrak')
                    ->rows(6)
                    ->columnSpanFull(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'writing' => 'Writing',
                        'internal_review' => 'Internal review',
                        'submitted' => 'Submitted',
                        'revision' => 'Revision',
                        'accepted' => 'Accepted',
                        'published' => 'Published',
                    ])
                    ->default('draft')
                    ->required(),
                DateTimePicker::make('published_at')
                    ->label('Tanggal terbit'),
            ]);
    }
}
