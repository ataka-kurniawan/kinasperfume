<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Schema;
use function Pest\Laravel\options;
use Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->required()
                    ->label('name')->options(Category::query()->pluck('name', 'id')),
                TextInput::make('name')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(
                        fn($state, callable $set) =>
                        $set('slug', Str::slug($state))
                    ),
                TextInput::make('slug')
                    ->required()
                    ->disabled()      // tidak bisa diedit
                    ->dehydrated(),
                Textarea::make('description')
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->directory('products')
                    ->visibility('public'),
                Select::make('aromas')
                    ->relationship('aromas', 'name')
                    ->multiple()
                    ->preload()
                    ->required(),

                TextInput::make('tokopedia_url')
                    ->url(),
                TextInput::make('shopee_url')
                    ->url(),
                Repeater::make('sizes')
                    ->relationship()
                    ->label('Ukuran Produk')
                    ->schema([
                        TextInput::make('size_ml')
                            ->label('Ukuran (ml)')
                            ->numeric()
                            ->required(),

                        TextInput::make('price')
                            ->label('Harga')
                            ->numeric()
                            ->required(),

                        TextInput::make('stock')
                            ->label('Stok')
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(3)
                    ->createItemButtonLabel('Tambah Ukuran'),

                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
