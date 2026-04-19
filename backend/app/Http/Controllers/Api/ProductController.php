<?php

namespace App\Http\Controllers\Api;

use App\Models\Product;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;

class ProductController extends Controller
{
     public function index(Request $request)
    {
        $products = Product::with([
            'category',
            'aromas',
            'sizes',
        ])
        ->where('is_active', true)
        ->when($request->category, fn ($q) =>
            $q->whereHas('category', fn ($c) =>
                $c->where('slug', $request->category)
            )
        )
        ->when($request->aroma, fn ($q) =>
            $q->whereHas('aromas', fn ($a) =>
                $a->where('name', $request->aroma)
            )
        )
        ->latest()
        ->get();

        return ProductResource::collection($products);
    }

    // Detail product by slug
    public function show($slug)
    {
        $product = Product::with([
            'category',
            'aromas',
            'sizes',
        ])
        ->where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

        return new ProductResource($product);
    }
}
