<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Aroma extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    // Aroma dipakai oleh banyak produk
    public function products()
    {
        return $this->belongsToMany(
        Product::class,
        'aroma_products',
        'aroma_id',
        'product_id'
    );
    }
}
