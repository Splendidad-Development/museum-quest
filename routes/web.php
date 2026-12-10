<?php

use App\Http\Controllers\BarrierCodeAttemptController;
use App\Http\Controllers\CarePlanController;
use App\Http\Controllers\ChamberBriefingController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ExportDownloadController;
use App\Http\Controllers\ExportUnlockController;
use App\Http\Controllers\GameChamberController;
use App\Http\Controllers\GameSessionController;
use App\Http\Middleware\EnsureExportIsUnlocked;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'MuseumQuest/Start')->name('home');

Route::post('/games', [GameSessionController::class, 'store'])->name('game-sessions.store');
Route::get('/games/{gameSession}', [GameSessionController::class, 'show'])->name('game-sessions.show');

Route::prefix('/games/{gameSession}/chambers/{chamber}')
    ->name('game-sessions.chambers.')
    ->group(function () {
        Route::post('/', [GameChamberController::class, 'store'])->name('store');
        Route::get('/', [GameChamberController::class, 'show'])->name('show');
        Route::post('/briefing', [ChamberBriefingController::class, 'store'])->name('briefing.store');
        Route::post('/barrier-code-attempts', [BarrierCodeAttemptController::class, 'store'])->name('barrier-code-attempts.store');
        Route::post('/care-plan', [CarePlanController::class, 'store'])->name('care-plan.store');
    });

Route::get('/export', [ExportController::class, 'show'])->name('export.show');
Route::post('/export/unlock', [ExportUnlockController::class, 'store'])->name('export.unlock');
Route::delete('/export/unlock', [ExportUnlockController::class, 'destroy'])->name('export.lock');
Route::get('/export/download/{format}', [ExportDownloadController::class, 'show'])
    ->middleware(EnsureExportIsUnlocked::class)
    ->name('export.download');
