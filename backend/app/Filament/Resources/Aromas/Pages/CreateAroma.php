<?php

namespace App\Filament\Resources\Aromas\Pages;

use App\Filament\Resources\Aromas\AromaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAroma extends CreateRecord
{
    protected static string $resource = AromaResource::class;

     protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
