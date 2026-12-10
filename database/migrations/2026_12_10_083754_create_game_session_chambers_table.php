<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('game_session_chambers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('chamber_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('sequence');
            $table->string('step')->default('briefing');
            $table->unsignedSmallInteger('barrier_code_attempts')->default(0);
            $table->timestamp('barrier_code_unlocked_at')->nullable();
            $table->foreignId('selected_regimen_id')->nullable()->constrained('regimens')->restrictOnDelete();
            $table->boolean('is_correct')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['game_session_id', 'chamber_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_session_chambers');
    }
};
