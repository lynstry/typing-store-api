<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;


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
        'slug' => $this->slug,
        'name' => $this->name,
        'price' => [
            'amount' => $this->price,
            'currency' => 'UAH'
        ],
        'image_url' => $this->image ? Storage::disk('public')->url($this->image) : null,
        'category' => $this->category ?? null,
        'in_stock' => (int) $this->stock > 0,
];
    }
}
