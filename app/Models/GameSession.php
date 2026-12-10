<?php

namespace App\Models;

use App\Enums\ChamberStep;
use App\Enums\GameSessionStatus;
use Database\Factories\GameSessionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * One independent play-through of the quest. Every "Start game" creates a new
 * session, and all progress hangs off it, so concurrent players never share state.
 *
 * @property int $id
 * @property string $uuid
 * @property GameSessionStatus $status
 * @property int $correct_care_plans
 * @property Carbon|null $completed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['status', 'correct_care_plans', 'completed_at'])]
class GameSession extends Model
{
    /** @use HasFactory<GameSessionFactory> */
    use HasFactory, HasUuids;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'in_progress',
        'correct_care_plans' => 0,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => GameSessionStatus::class,
            'correct_care_plans' => 'integer',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * @return list<string>
     */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /**
     * @return HasMany<GameSessionChamber, $this>
     */
    public function sessionChambers(): HasMany
    {
        return $this->hasMany(GameSessionChamber::class);
    }

    public function isCompleted(): bool
    {
        return $this->status === GameSessionStatus::Completed;
    }

    public function findSessionChamber(Chamber $chamber): ?GameSessionChamber
    {
        return $this->sessionChambers()->whereBelongsTo($chamber)->first();
    }

    /**
     * Start (or resume) a chamber within this session.
     */
    public function enterChamber(Chamber $chamber): GameSessionChamber
    {
        return $this->findSessionChamber($chamber)
            ?? $this->sessionChambers()->createOrFirst(
                ['chamber_id' => $chamber->id],
                ['sequence' => $this->sessionChambers()->count() + 1],
            );
    }

    /**
     * Finish the session once every chamber has a care plan.
     */
    public function completeIfAllChambersFinished(): void
    {
        $finishedChambers = $this->sessionChambers()
            ->where('step', ChamberStep::Completed)
            ->get(['is_correct']);

        if ($finishedChambers->count() < Chamber::count()) {
            return;
        }

        $this->update([
            'status' => GameSessionStatus::Completed,
            'correct_care_plans' => $finishedChambers->where('is_correct', true)->count(),
            'completed_at' => now(),
        ]);
    }
}
