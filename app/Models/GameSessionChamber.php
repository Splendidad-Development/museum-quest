<?php

namespace App\Models;

use App\Enums\ChamberStep;
use Database\Factories\GameSessionChamberFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * A player's progress through one chamber within one game session.
 *
 * @property int $id
 * @property int $game_session_id
 * @property int $chamber_id
 * @property int $sequence
 * @property ChamberStep $step
 * @property int $barrier_code_attempts
 * @property Carbon|null $barrier_code_unlocked_at
 * @property int|null $selected_regimen_id
 * @property bool|null $is_correct
 * @property Carbon|null $completed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read GameSession $gameSession
 * @property-read Chamber $chamber
 * @property-read Regimen|null $selectedRegimen
 */
#[Fillable([
    'chamber_id',
    'sequence',
    'step',
    'barrier_code_attempts',
    'barrier_code_unlocked_at',
    'selected_regimen_id',
    'is_correct',
    'completed_at',
])]
class GameSessionChamber extends Model
{
    /** @use HasFactory<GameSessionChamberFactory> */
    use HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'step' => 'briefing',
        'barrier_code_attempts' => 0,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sequence' => 'integer',
            'step' => ChamberStep::class,
            'barrier_code_attempts' => 'integer',
            'barrier_code_unlocked_at' => 'datetime',
            'is_correct' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<GameSession, $this>
     */
    public function gameSession(): BelongsTo
    {
        return $this->belongsTo(GameSession::class);
    }

    /**
     * @return BelongsTo<Chamber, $this>
     */
    public function chamber(): BelongsTo
    {
        return $this->belongsTo(Chamber::class);
    }

    /**
     * @return BelongsTo<Regimen, $this>
     */
    public function selectedRegimen(): BelongsTo
    {
        return $this->belongsTo(Regimen::class, 'selected_regimen_id');
    }

    public function isOnStep(ChamberStep $step): bool
    {
        return $this->step === $step;
    }

    public function acknowledgeBriefing(): void
    {
        if ($this->isOnStep(ChamberStep::Briefing)) {
            $this->update([
                'step' => $this->chamber->skipsBarrierCode() ? ChamberStep::CarePlan : ChamberStep::BarrierCode,
            ]);
        }
    }

    /**
     * Record a barrier code attempt and unlock the care plan step when it is correct.
     */
    public function attemptBarrierCode(int $ceramides, int $cholesterol, int $freeFattyAcid): bool
    {
        $this->increment('barrier_code_attempts');

        if (! $this->chamber->isUnlockedBy($ceramides, $cholesterol, $freeFattyAcid)) {
            return false;
        }

        $this->update([
            'step' => ChamberStep::CarePlan,
            'barrier_code_unlocked_at' => now(),
        ]);

        return true;
    }

    public function chooseCarePlan(Regimen $regimen): void
    {
        DB::transaction(function () use ($regimen) {
            $this->update([
                'step' => ChamberStep::Completed,
                'selected_regimen_id' => $regimen->id,
                'is_correct' => $regimen->id === $this->chamber->correct_regimen_id,
                'completed_at' => now(),
            ]);

            $this->gameSession->completeIfAllChambersFinished();
        });
    }
}
