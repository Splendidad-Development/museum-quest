<?php

namespace App\Models;

use Database\Factories\RegimenFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A product combination the player can pick as a patient's care plan.
 *
 * @property int $id
 * @property string $slug
 * @property int $position
 * @property string $brand_label
 * @property string $name
 * @property string $full_name
 * @property list<string> $product_images
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['slug', 'position', 'brand_label', 'name', 'full_name', 'product_images'])]
class Regimen extends Model
{
    /** @use HasFactory<RegimenFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'product_images' => 'array',
        ];
    }
}
