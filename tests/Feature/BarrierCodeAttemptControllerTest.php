<?php

use App\Enums\ChamberStep;
use App\Models\GameSessionChamber;

function barrierCodeAttemptUrl(GameSessionChamber $sessionChamber): string
{
    return route('game-sessions.chambers.barrier-code-attempts.store', [$sessionChamber->gameSession, $sessionChamber->chamber]);
}

it('unlocks the care plan when the player enters the correct ratio', function () {
    $sessionChamber = GameSessionChamber::factory()->onStep(ChamberStep::BarrierCode)->create();

    $this->post(barrierCodeAttemptUrl($sessionChamber), [
        'ceramides' => 3,
        'cholesterol' => 1,
        'free_fatty_acid' => 1,
    ])->assertRedirect(route('game-sessions.chambers.show', [$sessionChamber->gameSession, $sessionChamber->chamber]));

    expect($sessionChamber->fresh())
        ->step->toBe(ChamberStep::CarePlan)
        ->barrier_code_attempts->toBe(1)
        ->barrier_code_unlocked_at->not->toBeNull();
});

it('rejects a wrong ratio, counts the attempt and keeps the player on the barrier code', function () {
    $sessionChamber = GameSessionChamber::factory()->onStep(ChamberStep::BarrierCode)->create();

    $this->post(barrierCodeAttemptUrl($sessionChamber), [
        'ceramides' => 1,
        'cholesterol' => 1,
        'free_fatty_acid' => 1,
    ])->assertSessionHasErrors(['ratio' => 'That ratio does not unlock the barrier. Try again.']);

    expect($sessionChamber->fresh())
        ->step->toBe(ChamberStep::BarrierCode)
        ->barrier_code_attempts->toBe(1)
        ->barrier_code_unlocked_at->toBeNull();
});

it('rejects lipid amounts outside the counter range', function (array $ratio, string $invalidField) {
    $sessionChamber = GameSessionChamber::factory()->onStep(ChamberStep::BarrierCode)->create();

    $this->post(barrierCodeAttemptUrl($sessionChamber), $ratio)
        ->assertSessionHasErrors($invalidField);

    expect($sessionChamber->fresh()->barrier_code_attempts)->toBe(0);
})->with([
    'missing ceramides' => [['cholesterol' => 1, 'free_fatty_acid' => 1], 'ceramides'],
    'negative cholesterol' => [['ceramides' => 3, 'cholesterol' => -1, 'free_fatty_acid' => 1], 'cholesterol'],
    'free fatty acid above nine' => [['ceramides' => 3, 'cholesterol' => 1, 'free_fatty_acid' => 10], 'free_fatty_acid'],
]);

it('ignores barrier code attempts once the chamber has moved past that step', function () {
    $sessionChamber = GameSessionChamber::factory()->completed()->create();

    $this->post(barrierCodeAttemptUrl($sessionChamber), [
        'ceramides' => 3,
        'cholesterol' => 1,
        'free_fatty_acid' => 1,
    ])->assertRedirect(route('game-sessions.chambers.show', [$sessionChamber->gameSession, $sessionChamber->chamber]));

    expect($sessionChamber->fresh())
        ->step->toBe(ChamberStep::Completed)
        ->barrier_code_attempts->toBe(1);
});
