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
        Schema::create('chambers', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->unsignedTinyInteger('position');
            $table->string('patient_name');
            $table->string('condition_label');
            $table->string('condition_title');
            $table->json('symptoms');
            $table->string('character_image');
            $table->string('skin_detail_image')->nullable();
            $table->unsignedTinyInteger('ceramides_ratio');
            $table->unsignedTinyInteger('cholesterol_ratio');
            $table->unsignedTinyInteger('free_fatty_acid_ratio');
            $table->foreignId('correct_regimen_id')->constrained('regimens')->restrictOnDelete();
            $table->text('explanation');
            $table->text('key_learning');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chambers');
    }
};
