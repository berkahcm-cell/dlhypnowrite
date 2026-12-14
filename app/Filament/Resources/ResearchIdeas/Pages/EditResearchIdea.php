<?php

namespace App\Filament\Resources\ResearchIdeas\Pages;

use App\Filament\Resources\ResearchIdeas\ResearchIdeaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditResearchIdea extends EditRecord
{
    protected static string $resource = ResearchIdeaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
