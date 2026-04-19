<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Str;
use Illuminate\Support\Facades\Storage;
use Filament\Tables\Columns\BadgeColumn;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('category_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('slug')
                    ->searchable(),

                ImageColumn::make('image')
                    ->label('Image')
                    ->getStateUsing(function ($record) {
                        $v = $record->image;

                        if (!$v)
                            return null;

                        // kalau sudah URL, pakai langsung
                        if (Str::startsWith($v, ['http://', 'https://'])) {
                            return $v;
                        }

                        // hapus prefix yang bikin dobel
                        $v = ltrim($v, '/');
                        $v = Str::replaceFirst('public/storage/', '', $v);
                        $v = Str::replaceFirst('storage/', '', $v);

                        return asset('storage/' . $v);
                    })
                    ->square()
                    ->size(48),

                BadgeColumn::make('aromas.name')
                    ->label('Aroma')
                    ->separator(', ')
                    ->colors(['primary']),
                TextColumn::make('sizes')
                    ->label('Ukuran')
                    ->getStateUsing(
                        fn($record) =>
                        $record->sizes
                            ->map(fn($s) => "{$s->size_ml}ml")
                            ->join(', ')
                    ),

                TextColumn::make('tokopedia_url')
                    ->searchable(),
                TextColumn::make('shopee_url')
                    ->searchable(),
                IconColumn::make('is_active')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
