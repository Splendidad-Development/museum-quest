<?php

namespace App\Http\Resources;

use App\Models\Chamber;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * The public face of a chamber. The barrier code ratio and the correct care
 * plan are deliberately left out so the answers never reach the browser early.
 *
 * @mixin Chamber
 */
class ChamberResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array{slug: string, position: int, patient_name: string, condition_label: string, condition_title: string, symptoms: list<string>, character_image: string, skin_detail_image: string|null}
     */
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'position' => $this->position,
            'patient_name' => $this->patient_name,
            'condition_label' => $this->condition_label,
            'condition_title' => $this->condition_title,
            'symptoms' => $this->symptoms,
            'character_image' => asset($this->character_image),
            'skin_detail_image' => $this->skin_detail_image ? asset($this->skin_detail_image) : null,
        ];
    }
}
