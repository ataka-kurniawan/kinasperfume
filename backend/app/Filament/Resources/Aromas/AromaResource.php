<?php

namespace App\Filament\Resources\Aromas;

use App\Filament\Resources\Aromas\Pages\CreateAroma;
use App\Filament\Resources\Aromas\Pages\EditAroma;
use App\Filament\Resources\Aromas\Pages\ListAromas;
use App\Filament\Resources\Aromas\Schemas\AromaForm;
use App\Filament\Resources\Aromas\Tables\AromasTable;
use App\Models\Aroma;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AromaResource extends Resource
{
    protected static ?string $model = Aroma::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return AromaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AromasTable::configure($table);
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
            'index' => ListAromas::route('/'),
            'create' => CreateAroma::route('/create'),
            'edit' => EditAroma::route('/{record}/edit'),
        ];
    }
}
