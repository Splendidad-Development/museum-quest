<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import { store as attemptBarrierCode } from '@/actions/App/Http/Controllers/BarrierCodeAttemptController';
import ChamberProgressHud from '@/components/museum-quest/ChamberProgressHud.vue';
import GameStage from '@/components/museum-quest/GameStage.vue';
import GoldButton from '@/components/museum-quest/GoldButton.vue';
import LipidStation from '@/components/museum-quest/LipidStation.vue';
import ScreenHeading from '@/components/museum-quest/ScreenHeading.vue';
import { chamberEyebrow, questAssets } from '@/lib/museum-quest';
import type { Chamber, ChamberProgress, GameSessionReference } from '@/types';

const props = defineProps<{
    gameSession: GameSessionReference;
    chamber: Chamber;
    progress: ChamberProgress;
    attempts: number;
}>();

const form = useForm({
    ceramides: 1,
    cholesterol: 1,
    free_fatty_acid: 1,
});

/** The server reports a wrong ratio under "ratio", and out-of-range input per field. */
const errorMessage = computed<string | undefined>(() => {
    const errors: Partial<Record<string, string>> = form.errors;

    return (
        errors.ratio ??
        errors.ceramides ??
        errors.cholesterol ??
        errors.free_fatty_acid
    );
});

function confirmRatio(): void {
    form.submit(
        attemptBarrierCode({
            gameSession: props.gameSession,
            chamber: props.chamber,
        }),
    );
}
</script>

<template>
    <Head :title="`Barrier Code · ${chamber.patient_name}`" />

    <GameStage>
        <ChamberProgressHud :progress="progress" />

        <ScreenHeading
            :eyebrow="chamberEyebrow(chamber.position, chamber.patient_name)"
            title="UNLOCK THE BARRIER CODE"
            :subtitle="errorMessage ?? 'ENTER THE CORRECT RATIO'"
            :has-error="Boolean(errorMessage)"
        />

        <form @submit.prevent="confirmRatio">
            <div
                class="absolute inset-x-0 top-[318px] flex justify-center gap-[115px]"
                @click="form.clearErrors()"
            >
                <LipidStation
                    v-model="form.ceramides"
                    name="CERAMIDES"
                    :station-image="questAssets.stations.ceramides.station"
                    :orb-image="questAssets.stations.ceramides.orb"
                    :plaque-top="435"
                />
                <LipidStation
                    v-model="form.cholesterol"
                    name="CHOLESTEROL"
                    :station-image="questAssets.stations.cholesterol.station"
                    :orb-image="questAssets.stations.cholesterol.orb"
                    :plaque-top="456"
                />
                <LipidStation
                    v-model="form.free_fatty_acid"
                    name="FREE FATTY ACID"
                    :station-image="questAssets.stations.freeFattyAcid.station"
                    :orb-image="questAssets.stations.freeFattyAcid.orb"
                    :plaque-top="441"
                />
            </div>

            <div class="absolute top-[863px] left-[610px]">
                <GoldButton label="CONFIRM RATIO" :disabled="form.processing" />
            </div>
        </form>
    </GameStage>
</template>
