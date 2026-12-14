<?php

namespace App\Filament\Resources\ResearchIdeas;

use App\Filament\Resources\ResearchIdeas\Pages\CreateResearchIdea;
use App\Filament\Resources\ResearchIdeas\Pages\EditResearchIdea;
use App\Filament\Resources\ResearchIdeas\Pages\ListResearchIdeas;
use App\Filament\Resources\ResearchIdeas\Schemas\ResearchIdeaForm;
use App\Filament\Resources\ResearchIdeas\Tables\ResearchIdeasTable;
use App\Models\ResearchIdea;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ResearchIdeaResource extends Resource
{
    protected static ?string $model = ResearchIdea::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Riset & Inovasi';

    protected static ?string $navigationLabel = 'Research Idea Bank';

    protected static ?string $modelLabel = 'ide penelitian';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return ResearchIdeaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ResearchIdeasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListResearchIdeas::route('/'),
            'create' => CreateResearchIdea::route('/create'),
            'edit' => EditResearchIdea::route('/{record}/edit'),
        ];
    }
}
