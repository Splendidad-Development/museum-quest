<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import { show as showGameSession } from '@/actions/App/Http/Controllers/GameSessionController';
import ChamberProgressHud from '@/components/museum-quest/ChamberProgressHud.vue';
import GameStage from '@/components/museum-quest/GameStage.vue';
import GoldButton from '@/components/museum-quest/GoldButton.vue';
import ProductPackshots from '@/components/museum-quest/ProductPackshots.vue';
import ScreenHeading from '@/components/museum-quest/ScreenHeading.vue';
import { chamberEyebrow, questAssets } from '@/lib/museum-quest';
import type {
    Chamber,
    ChamberOutcome,
    ChamberProgress,
    GameSessionReference,
} from '@/types';

const props = defineProps<{
    gameSession: GameSessionReference;
    chamber: Chamber;
    progress: ChamberProgress;
    outcome: ChamberOutcome;
    isGameFinished: boolean;
}>();

const continueUrl = computed(() => showGameSession.url(props.gameSession));
</script>

<template>
    <Head
        :title="`${outcome.is_correct ? 'Care Plan Complete' : 'Review'} · ${chamber.patient_name}`"
    />

    <GameStage>
        <ChamberProgressHud :progress="progress" />

        <ScreenHeading
            :eyebrow="chamberEyebrow(chamber.position, chamber.patient_name)"
            :title="
                outcome.is_correct
                    ? 'CARE PLAN COMPLETE'
                    : 'REVIEW THE CARE PLAN'
            "
            :subtitle="
                outcome.is_correct
                    ? 'CORRECT CHOICE'
                    : 'HERE IS THE RIGHT REGIMEN'
            "
        />

        <div class="absolute top-[400px] left-[150px] h-[420px] w-[480px]">
            <img
                :src="questAssets.arches[outcome.is_correct ? 'green' : 'red']"
                alt=""
                class="pointer-events-none absolute inset-0 size-full object-contain"
                :class="
                    outcome.is_correct
                        ? 'drop-shadow-[0_0_45px_#08fb00b3]'
                        : 'drop-shadow-[0_0_45px_#fb0000b3]'
                "
            />
            <p
                aria-hidden="true"
                class="absolute inset-x-0 top-[130px] text-center text-[110px] font-bold"
                :class="
                    outcome.is_correct
                        ? 'text-quest-success'
                        : 'text-quest-danger'
                "
            >
                {{ outcome.is_correct ? '✓' : '!' }}
            </p>
            <ProductPackshots
                v-if="outcome.is_correct"
                class="absolute inset-x-0 top-[275px]"
                :images="outcome.correct_regimen.product_images"
                :alt="outcome.correct_regimen.full_name"
                :width="135"
                :height="175"
                :gap="20"
            />
            <ProductPackshots
                v-else
                class="absolute inset-x-0 top-[193px]"
                :images="outcome.selected_regimen.product_images"
                :alt="`Your choice: ${outcome.selected_regimen.full_name}`"
                :width="160"
                :height="268"
            />
        </div>

        <section
            class="absolute top-[350px] left-[750px] flex min-h-[525px] w-[1070px] flex-col rounded-[30px] bg-quest-ink/85 px-[60px] pt-[40px] pb-[25px]"
        >
            <ProductPackshots
                v-if="!outcome.is_correct"
                class="absolute top-[65px] right-[104px]"
                :images="outcome.correct_regimen.product_images"
                :alt="outcome.correct_regimen.full_name"
                :width="84"
                :height="146"
                :gap="4"
            />

            <h2
                class="font-display text-[32px] font-bold"
                :class="
                    outcome.is_correct
                        ? 'text-quest-success'
                        : 'text-quest-danger'
                "
            >
                {{
                    outcome.is_correct
                        ? 'CORRECT — GREEN LIGHT'
                        : 'NOT QUITE — RED LIGHT'
                }}
            </h2>
            <p class="mt-[22px] text-[23px] font-semibold text-quest-gold">
                CORRECT CARE PLAN
            </p>
            <p
                class="mt-[15px] font-display text-[31px] font-bold text-quest-cream"
            >
                {{ outcome.correct_regimen.full_name }}
            </p>
            <p class="mt-[50px] text-[26px] text-quest-mist">
                {{ outcome.explanation }}
            </p>

            <div class="mt-auto pt-[30px]">
                <p class="text-[21px] font-semibold text-quest-gold">
                    KEY LEARNING
                </p>
                <p class="mt-[6px] text-[22px] text-quest-mist">
                    {{ outcome.key_learning }}
                </p>
            </div>
        </section>

        <div class="absolute top-[875px] left-[610px]">
            <GoldButton
                :label="isGameFinished ? 'FINISH GAME' : 'NEXT CHAMBER'"
                :href="continueUrl"
            />
        </div>
    </GameStage>
</template>
