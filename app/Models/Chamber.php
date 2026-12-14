<?php

namespace App\Models;

use Database\Factories\ChamberFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A patient case: the content of one chamber of the quest.
 *
 * @property int $id
 * @property string $slug
 * @property int $position
 * @property string $patient_name
 * @property string $condition_label
 * @property string $condition_title
 * @property list<string> $symptoms
 * @property string $character_image
 * @property string|null $skin_detail_image
 * @property int $ceramides_ratio
 * @property int $cholesterol_ratio
 * @property int $free_fatty_acid_ratio
 * @property int $correct_regimen_id
 * @property string $explanation
 * @property string $key_learning
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Regimen $correctRegimen
 */
#[Fillable([
    'slug',
    'position',
    'patient_name',
    'condition_label',
    'condition_title',
    'symptoms',
    'character_image',
    'skin_detail_image',
    'ceramides_ratio',
    'cholesterol_ratio',
    'free_fatty_acid_ratio',
    'correct_regimen_id',
    'explanation',
    'key_learning',
])]
class Chamber extends Model
{
    /** @use HasFactory<ChamberFactory> */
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
            'symptoms' => 'array',
            'ceramides_ratio' => 'integer',
            'cholesterol_ratio' => 'integer',
            'free_fatty_acid_ratio' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return BelongsTo<Regimen, $this>
     */
    public function correctRegimen(): BelongsTo
    {
        return $this->belongsTo(Regimen::class, 'correct_regimen_id');
    }

    /**
     * Whether this chamber goes straight from the briefing to the care plan.
     */
    public function skipsBarrierCode(): bool
    {
        return $this->slug === 'amira';
    }

    public function isUnlockedBy(int $ceramides, int $cholesterol, int $freeFattyAcid): bool
    {
        return $ceramides === $this->ceramides_ratio
            && $cholesterol === $this->cholesterol_ratio
            && $freeFattyAcid === $this->free_fatty_acid_ratio;
    }
}
