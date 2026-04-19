<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
     use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'image',
        'tokopedia_url',
        'shopee_url',
        'is_active',
    ];

    // Produk milik satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Produk punya banyak ukuran
    public function sizes()
    {
        return $this->hasMany(ProductSize::class);
    }

    // Produk punya banyak aroma
    public function aromas()
    {
       return $this->belongsToMany(
        Aroma::class,
        'aroma_products', // nama pivot table
        'product_id',
        'aroma_id'
    );
    }
}
