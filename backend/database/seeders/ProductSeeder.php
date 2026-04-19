<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $category = Category::where('slug', 'parfum-wanita')->first();

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Kinas Blossom',
            'slug' => 'kinas-blossom',
            'description' => 'Parfum wanita dengan aroma floral dan vanilla yang lembut.',
            'image' => 'products/kinas-blossom.jpg',
            'tokopedia_url' => 'https://tokopedia.com/kinasperfume/kinas-blossom',
            'shopee_url' => 'https://shopee.co.id/kinasperfume/kinas-blossom',
            'is_active' => true,
        ]);

        // Attach aroma (Floral, Vanilla, Musk)
        $product->aromas()->sync([1, 2, 3]);

        // Buat ukuran produk
        $product->sizes()->createMany([
            [
                'size_ml' => 30,
                'price' => 150000,
                'stock' => 25,
            ],
            [
                'size_ml' => 50,
                'price' => 250000,
                'stock' => 15,
            ],
        ]);
    }
}
