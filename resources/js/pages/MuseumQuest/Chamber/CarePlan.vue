<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { store as chooseCarePlan } from '@/actions/App/Http/Controllers/CarePlanController';
import ChamberProgressHud from '@/components/museum-quest/ChamberProgressHud.vue';
import GameStage from '@/components/museum-quest/GameStage.vue';
import GoldButton from '@/components/museum-quest/GoldButton.vue';
import RegimenCard from '@/components/museum-quest/RegimenCard.vue';
import ScreenHeading from '@/components/museum-quest/ScreenHeading.vue';
import { chamberEyebrow } from '@/lib/museum-quest';
import type {
    Chamber,
    ChamberProgress,
    GameSessionReference,
    Regimen,
} from '@/types';

const props = defineProps<{
    gameSession: GameSessionReference;
    chamber: Chamber;
    progress: ChamberProgress;
    regimens: Regimen[];
}>();

const form = useForm<{ regimen_id: number | null }>({ regimen_id: null });

function selectRegimen(regimen: Regimen): void {
    form.regimen_id = regimen.id;
    form.clearErrors();
}

function buildCarePlan(): void {
    form.submit(
        chooseCarePlan({
            gameSession: props.gameSession,
            chamber: props.chamber,
        }),
    );
}
</script>

<template>
    <Head :title="`Care Plan · ${chamber.patient_name}`" />

    <GameStage>
        <ChamberProgressHud :progress="progress" />

        <ScreenHeading
            :eyebrow="chamberEyebrow(chamber.position, chamber.patient_name)"
            title="BUILD THE CARE PLAN"
            :subtitle="
                form.errors.regimen_id ??
                'SELECT THE PRODUCT COMBINATION FOR THIS PATIENT'
            "
            :has-error="Boolean(form.errors.regimen_id)"
        />

        <form @submit.prevent="buildCarePlan">
            <div
                role="radiogroup"
                aria-label="Product combinations"
                class="absolute inset-x-0 top-[355px] flex justify-center gap-[35px]"
            >
                <RegimenCard
                    v-for="regimen in regimens"
                    :key="regimen.id"
                    :regimen="regimen"
                    :selected="form.regimen_id === regimen.id"
                    @select="selectRegimen(regimen)"
                />
            </div>

            <div class="absolute top-[870px] left-[610px]">
                <GoldButton
                    label="BUILD THE CARE PLAN"
                    :disabled="form.regimen_id === null || form.processing"
                />
            </div>
        </form>
    </GameStage>
</template>
