<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'image' => $this->image
                ? asset('storage/' . $this->image)
                : null,

            'category' => [
                'id' => $this->category?->id,
                'name' => $this->category?->name,
                'slug' => $this->category?->slug,
            ],

            'aromas' => $this->aromas->map(fn ($aroma) => [
                'id' => $aroma->id,
                'name' => $aroma->name,
            ]),

            'sizes' => $this->sizes->map(fn ($size) => [
                'size_ml' => $size->size_ml,
                'price' => $size->price,
                'stock' => $size->stock,
            ]),

            'tokopedia_url' => $this->tokopedia_url,
            'shopee_url' => $this->shopee_url,
        ];
    }
}
