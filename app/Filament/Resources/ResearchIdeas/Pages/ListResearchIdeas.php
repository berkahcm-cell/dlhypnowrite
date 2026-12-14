<?php

namespace App\Filament\Resources\ResearchIdeas\Pages;

use App\Filament\Resources\ResearchIdeas\ResearchIdeaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListResearchIdeas extends ListRecords
{
    protected static string $resource = ResearchIdeaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
