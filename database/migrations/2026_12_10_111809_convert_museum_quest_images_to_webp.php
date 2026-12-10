<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The game images were re-encoded from PNG to smaller WebP files, so point the
 * stored chamber and regimen image paths at the new files.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->swapExtension('.png', '.webp');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->swapExtension('.webp', '.png');
    }

    private function swapExtension(string $from, string $to): void
    {
        $swap = fn (?string $path): ?string => $path === null ? null : preg_replace('/'.preg_quote($from, '/').'$/', $to, $path);

        foreach (DB::table('chambers')->get(['id', 'character_image', 'skin_detail_image']) as $chamber) {
            DB::table('chambers')->where('id', $chamber->id)->update([
                'character_image' => $swap($chamber->character_image),
                'skin_detail_image' => $swap($chamber->skin_detail_image),
            ]);
        }

        foreach (DB::table('regimens')->get(['id', 'product_images']) as $regimen) {
            DB::table('regimens')->where('id', $regimen->id)->update([
                'product_images' => json_encode(array_map($swap, json_decode($regimen->product_images, true))),
            ]);
        }
    }
};
