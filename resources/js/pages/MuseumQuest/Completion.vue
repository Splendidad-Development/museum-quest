<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { store as startGame } from '@/actions/App/Http/Controllers/GameSessionController';
import ChamberPortrait from '@/components/museum-quest/ChamberPortrait.vue';
import GameStage from '@/components/museum-quest/GameStage.vue';
import GoldButton from '@/components/museum-quest/GoldButton.vue';
import ScreenHeading from '@/components/museum-quest/ScreenHeading.vue';
import { padPosition } from '@/lib/museum-quest';
import type { CompletionResult } from '@/types';

defineProps<{
    correctCarePlans: number;
    results: CompletionResult[];
}>();
</script>

<template>
    <Head title="Guardian of the Barrier" />

    <GameStage>
        <ScreenHeading
            eyebrow="ALL THREE CHAMBERS COMPLETE"
            title="GUARDIAN OF THE BARRIER"
            subtitle="You completed every patient care challenge."
        />

        <ul
            class="absolute inset-x-0 top-[312px] flex justify-center gap-[70px]"
            :aria-label="`${correctCarePlans} of ${results.length} care plans correct`"
        >
            <li
                v-for="result in results"
                :key="result.chamber.slug"
                class="relative flex w-[510px] flex-col items-center"
            >
                <ChamberPortrait
                    :character-image="result.chamber.character_image"
                    :patient-name="result.chamber.patient_name"
                    :variant="result.is_correct ? 'green' : 'red'"
                />
                <div
                    class="relative -mt-[42px] flex h-[170px] w-[510px] flex-col items-center rounded-[25px] bg-quest-ink/86 px-[20px] pt-[25px] text-center"
                >
                    <p
                        class="font-display text-[25px] font-bold text-quest-gold"
                    >
                        CHAMBER {{ padPosition(result.chamber.position) }}
                    </p>
                    <p
                        class="mt-[6px] text-[22px] font-semibold text-quest-mist"
                    >
                        {{ result.chamber.condition_label }}
                    </p>
                    <p class="mt-[8px] text-[22px] text-quest-cream">
                        {{ result.correct_regimen_name }}
                    </p>
                </div>
            </li>
        </ul>

        <Form
            v-bind="startGame.form()"
            class="absolute top-[881px] left-[610px]"
            #default="{ processing }"
        >
            <GoldButton label="Restart game" :disabled="processing" />
        </Form>
    </GameStage>
</template>
