<?php

namespace App\Filament\Resources\LearningMaterials\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class LearningMaterialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('material_category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),
                Select::make('class_id')
                    ->label('Kelas')
                    ->relationship('classRoom', 'name')
                    ->searchable()
                    ->preload(),
                Hidden::make('created_by')
                    ->default(fn () => auth()->id()),
                TextInput::make('title')
                    ->label('Judul materi')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (?string $state, callable $set) => $set('slug', Str::slug((string) $state))),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                Select::make('type')
                    ->label('Jenis materi')
                    ->options([
                        'text' => 'Teks',
                        'document' => 'Dokumen',
                        'video' => 'Video',
                        'audio' => 'Audio',
                        'link' => 'Tautan eksternal',
                    ])
                    ->default('text')
                    ->required(),
                RichEditor::make('content')
                    ->label('Konten')
                    ->columnSpanFull(),
                FileUpload::make('file_path')
                    ->label('Lampiran')
                    ->disk('local')
                    ->directory('materials')
                    ->maxSize(20480)
                    ->columnSpanFull(),
                TextInput::make('external_url')
                    ->label('URL eksternal')
                    ->url()
                    ->maxLength(2048),
                Select::make('status')
                    ->label('Status')
                    ->options(['draft' => 'Draft', 'published' => 'Terbit'])
                    ->default('draft')
                    ->required(),
                DateTimePicker::make('published_at')
                    ->label('Jadwal terbit'),
                TextInput::make('estimated_minutes')
                    ->label('Estimasi baca (menit)')
                    ->numeric(),
            ]);
    }
}
