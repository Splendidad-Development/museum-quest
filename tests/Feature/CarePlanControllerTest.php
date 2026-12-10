<?php

use App\Enums\ChamberStep;
use App\Enums\GameSessionStatus;
use App\Models\Chamber;
use App\Models\GameSession;
use App\Models\GameSessionChamber;
use App\Models\Regimen;

function carePlanUrl(GameSessionChamber $sessionChamber): string
{
    return route('game-sessions.chambers.care-plan.store', [$sessionChamber->gameSession, $sessionChamber->chamber]);
}

it('records a correct care plan and completes the chamber', function () {
    $sessionChamber = GameSessionChamber::factory()->onStep(ChamberStep::CarePlan)->create();
    Chamber::factory()->create();

    $this->post(carePlanUrl($sessionChamber), ['regimen_id' => $sessionChamber->chamber->correct_regimen_id])
        ->assertRedirect(route('game-sessions.chambers.show', [$sessionChamber->gameSession, $sessionChamber->chamber]));

    expect($sessionChamber->fresh())
        ->step->toBe(ChamberStep::Completed)
        ->is_correct->toBeTrue()
        ->selected_regimen_id->toBe($sessionChamber->chamber->correct_regimen_id)
        ->completed_at->not->toBeNull()
        ->and($sessionChamber->gameSession->fresh()->status)->toBe(GameSessionStatus::InProgress);
});

it('records an incorrect care plan', function () {
    $sessionChamber = GameSessionChamber::factory()->onStep(ChamberStep::CarePlan)->create();
    $wrongRegimen = Regimen::factory()->create();

    $this->post(carePlanUrl($sessionChamber), ['regimen_id' => $wrongRegimen->id]);

    expect($sessionChamber->fresh())
        ->step->toBe(ChamberStep::Completed)
        ->is_correct->toBeFalse()
        ->selected_regimen_id->toBe($wrongRegimen->id);
});

it('completes the game session and scores it when the last chamber gets a care plan', function () {
    $gameSession = GameSession::factory()->create();
    $finishedChamber = Chamber::factory()->create();
    GameSessionChamber::factory()->for($gameSession)->for($finishedChamber)->completed(isCorrect: false)->create();
    $lastChamber = GameSessionChamber::factory()->for($gameSession)->onStep(ChamberStep::CarePlan)->create(['sequence' => 2]);

    $this->post(carePlanUrl($lastChamber), ['regimen_id' => $lastChamber->chamber->correct_regimen_id]);

    expect($gameSession->fresh())
        ->status->toBe(GameSessionStatus::Completed)
        ->correct_care_plans->toBe(1)
        ->completed_at->not->toBeNull();
});

it('keeps each game session independent when players finish the same chamber', function () {
    $chamber = Chamber::factory()->create();
    $firstPlayer = GameSessionChamber::factory()->for($chamber)->onStep(ChamberStep::CarePlan)->create();
    $secondPlayer = GameSessionChamber::factory()->for($chamber)->onStep(ChamberStep::CarePlan)->create();
    $wrongRegimen = Regimen::factory()->create();

    $this->post(carePlanUrl($firstPlayer), ['regimen_id' => $chamber->correct_regimen_id]);
    $this->post(carePlanUrl($secondPlayer), ['regimen_id' => $wrongRegimen->id]);

    expect($firstPlayer->fresh()->is_correct)->toBeTrue()
        ->and($secondPlayer->fresh()->is_correct)->toBeFalse()
        ->and($firstPlayer->gameSession->fresh()->correct_care_plans)->toBe(1)
        ->and($secondPlayer->gameSession->fresh()->correct_care_plans)->toBe(0);
});

it('requires a care plan to be selected', function () {
    $sessionChamber = GameSessionChamber::factory()->onStep(ChamberStep::CarePlan)->create();

    $this->post(carePlanUrl($sessionChamber), [])
        ->assertSessionHasErrors(['regimen_id' => 'Select a product combination first.']);

    expect($sessionChamber->fresh()->step)->toBe(ChamberStep::CarePlan);
});

it('rejects a care plan that does not exist', function () {
    $sessionChamber = GameSessionChamber::factory()->onStep(ChamberStep::CarePlan)->create();

    $this->post(carePlanUrl($sessionChamber), ['regimen_id' => 999])
        ->assertSessionHasErrors('regimen_id');
});

it('ignores a care plan choice before the barrier code is unlocked', function () {
    $sessionChamber = GameSessionChamber::factory()->onStep(ChamberStep::BarrierCode)->create();

    $this->post(carePlanUrl($sessionChamber), ['regimen_id' => $sessionChamber->chamber->correct_regimen_id]);

    expect($sessionChamber->fresh())
        ->step->toBe(ChamberStep::BarrierCode)
        ->selected_regimen_id->toBeNull();
});
