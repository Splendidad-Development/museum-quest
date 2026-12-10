<?php

namespace Database\Factories;

use App\Enums\ChamberStep;
use App\Models\Chamber;
use App\Models\GameSession;
use App\Models\GameSessionChamber;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GameSessionChamber>
 */
class GameSessionChamberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'game_session_id' => GameSession::factory(),
            'chamber_id' => Chamber::factory(),
            'sequence' => 1,
            'step' => ChamberStep::Briefing,
            'barrier_code_attempts' => 0,
        ];
    }

    public function onStep(ChamberStep $step): static
    {
        return $this->state(fn (array $attributes) => [
            'step' => $step,
        ]);
    }

    /**
     * A chamber whose care plan has already been chosen.
     */
    public function completed(bool $isCorrect = true): static
    {
        return $this->state(fn (array $attributes) => [
            'step' => ChamberStep::Completed,
            'barrier_code_attempts' => 1,
            'barrier_code_unlocked_at' => now(),
            'is_correct' => $isCorrect,
            'completed_at' => now(),
        ]);
    }
}
