<?php

namespace App\Filament\Resources\Aromas\Pages;

use App\Filament\Resources\Aromas\AromaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAromas extends ListRecords
{
    protected static string $resource = AromaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
