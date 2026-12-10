<?php

namespace Database\Seeders;

use App\Models\Chamber;
use App\Models\Regimen;
use Illuminate\Database\Seeder;

class ChamberSeeder extends Seeder
{
    /**
     * Seed the three patient chambers. Requires the RegimenSeeder to have run.
     */
    public function run(): void
    {
        $regimenIds = Regimen::pluck('id', 'slug');

        $chambers = [
            [
                'slug' => 'sarah',
                'position' => 1,
                'patient_name' => 'Sarah',
                'condition_label' => 'MILD TO MODERATE',
                'condition_title' => 'MILD TO MODERATE ECZEMA',
                'symptoms' => [
                    'Dry, flaky skin on hands, forearms and neck',
                    'Intense itching that worsens at night',
                    'Red, irritated skin',
                    'Recurring flare-ups with stress or environmental triggers',
                ],
                'character_image' => 'images/museum-quest/character-sarah.webp',
                'skin_detail_image' => 'images/museum-quest/skin-detail-sarah.webp',
                'correct_regimen_id' => $regimenIds['dermcare-wash-cream'],
                'explanation' => 'For daily maintenance of mild to moderate eczema, QV DermCare Wash gently cleanses and hydrates, helps repair the skin barrier and helps retain moisture. QV DermCare Cream increases hydration and helps eczema skin retain moisture.',
                'key_learning' => 'Daily care: cleanse, hydrate and support barrier repair.',
            ],
            [
                'slug' => 'fares',
                'position' => 2,
                'patient_name' => 'Fares',
                'condition_label' => 'SEVERE DRY & CRACKED',
                'condition_title' => 'SEVERE DRY & CRACKED ECZEMA',
                'symptoms' => [
                    'Very dry, cracked and scaly patches on extremities',
                    'Persistent itching and discomfort',
                    'Thickened skin with excoriation from scratching',
                    'No signs of infection or secondary complications',
                ],
                'character_image' => 'images/museum-quest/character-fares.webp',
                'skin_detail_image' => null,
                'correct_regimen_id' => $regimenIds['dermcare-wash-sting-free-ointment'],
                'explanation' => 'For severe eczema with very dry, cracked skin, QV DermCare Sting-Free Ointment provides 24-hour hydration and helps repair and support skin-barrier function. Safflower Seed Oil helps replenish skin lipids, while Petrolatum and Liquid Paraffin help reduce water loss.',
                'key_learning' => 'Very dry skin needs an ointment base with more lipids.',
            ],
            [
                'slug' => 'amira',
                'position' => 3,
                'patient_name' => 'Amira',
                'condition_label' => 'INFECTED FLARE-UP',
                'condition_title' => 'SEVERE INFECTED ECZEMA FLARE-UP',
                'symptoms' => [
                    'Red, inflamed and oozing patches',
                    'Pus-filled blisters and crusting',
                    'Increased pain and tenderness',
                    'Fever and malaise may occur',
                ],
                'character_image' => 'images/museum-quest/character-amira.webp',
                'skin_detail_image' => null,
                'correct_regimen_id' => $regimenIds['flare-up-wash-cream'],
                'explanation' => 'For severe infected eczema flare-ups, QV Flare Up Wash provides antibacterial activity with a low-irritation, non-drying formula. QV Flare Up Cream provides anti-irritation action and a triple moisturiser formula.',
                'key_learning' => 'The Wash provides antibacterial activity; the Cream adds anti-irritation and moisturising support.',
            ],
        ];

        foreach ($chambers as $chamber) {
            Chamber::updateOrCreate(['slug' => $chamber['slug']], [
                ...$chamber,
                'ceramides_ratio' => 3,
                'cholesterol_ratio' => 1,
                'free_fatty_acid_ratio' => 1,
            ]);
        }
    }
}
