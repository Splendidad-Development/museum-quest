<?php

namespace Database\Seeders;

use App\Models\Regimen;
use Illuminate\Database\Seeder;

class RegimenSeeder extends Seeder
{
    /**
     * Seed the care plan options shown on the "Build the care plan" screen.
     */
    public function run(): void
    {
        $regimens = [
            [
                'slug' => 'dermcare-wash',
                'position' => 1,
                'brand_label' => 'QV DERMCARE',
                'name' => 'WASH ONLY',
                'full_name' => 'QV DermCare Wash',
                'product_images' => [
                    'images/museum-quest/product-dermcare-wash.webp',
                ],
            ],
            [
                'slug' => 'dermcare-wash-cream',
                'position' => 2,
                'brand_label' => 'QV DERMCARE',
                'name' => 'WASH + CREAM',
                'full_name' => 'QV DermCare Wash + Cream',
                'product_images' => [
                    'images/museum-quest/product-dermcare-wash.webp',
                    'images/museum-quest/product-dermcare-cream.webp',
                ],
            ],
            [
                'slug' => 'dermcare-wash-sting-free-ointment',
                'position' => 3,
                'brand_label' => 'QV DERMCARE',
                'name' => 'WASH + STING-FREE OINTMENT',
                'full_name' => 'QV DermCare Wash + Sting-Free Ointment',
                'product_images' => [
                    'images/museum-quest/product-dermcare-wash.webp',
                    'images/museum-quest/product-dermcare-sting-free-ointment.webp',
                ],
            ],
            [
                'slug' => 'flare-up-wash-cream',
                'position' => 4,
                'brand_label' => 'QV FLARE UP',
                'name' => 'WASH + CREAM',
                'full_name' => 'QV Flare Up Wash + Cream',
                'product_images' => [
                    'images/museum-quest/product-flare-up-wash.webp',
                    'images/museum-quest/product-flare-up-cream.webp',
                ],
            ],
        ];

        foreach ($regimens as $regimen) {
            Regimen::updateOrCreate(['slug' => $regimen['slug']], $regimen);
        }
    }
}
