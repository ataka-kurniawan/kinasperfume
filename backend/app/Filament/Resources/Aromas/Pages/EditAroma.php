<?php

namespace App\Filament\Resources\Aromas\Pages;

use App\Filament\Resources\Aromas\AromaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAroma extends EditRecord
{
    protected static string $resource = AromaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

     protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
