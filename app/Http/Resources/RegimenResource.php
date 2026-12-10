<?php

namespace App\Http\Resources;

use App\Models\Regimen;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Regimen
 */
class RegimenResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array{id: int, slug: string, position: int, brand_label: string, name: string, full_name: string, product_images: list<string>}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'position' => $this->position,
            'brand_label' => $this->brand_label,
            'name' => $this->name,
            'full_name' => $this->full_name,
            'product_images' => array_map(asset(...), $this->product_images),
        ];
    }
}
