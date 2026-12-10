<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { store as acknowledgeBriefing } from '@/actions/App/Http/Controllers/ChamberBriefingController';
import ChamberProgressHud from '@/components/museum-quest/ChamberProgressHud.vue';
import GameStage from '@/components/museum-quest/GameStage.vue';
import GoldButton from '@/components/museum-quest/GoldButton.vue';
import { questAssets } from '@/lib/museum-quest';
import type { Chamber, ChamberProgress, GameSessionReference } from '@/types';

defineProps<{
    gameSession: GameSessionReference;
    chamber: Chamber;
    progress: ChamberProgress;
}>();
</script>

<template>
    <Head :title="`Meet ${chamber.patient_name}`" />

    <GameStage>
        <ChamberProgressHud :progress="progress" />

        <p
            class="absolute top-[90px] left-[840px] w-[940px] text-center font-display text-[61px] font-bold text-quest-cream"
        >
            CHAMBER {{ chamber.position }}
        </p>

        <img
            :src="questAssets.arches.blue"
            alt=""
            class="pointer-events-none absolute top-[140px] left-[30px] h-[760px] w-[780px] object-contain drop-shadow-[0_4px_45px_#003cff]"
        />
        <img
            :src="chamber.character_image"
            :alt="chamber.patient_name"
            class="pointer-events-none absolute top-[190px] left-[65px] h-[715px] w-[700px] object-contain"
        />
        <img
            v-if="chamber.skin_detail_image"
            :src="chamber.skin_detail_image"
            :alt="`Close-up of ${chamber.patient_name}'s skin`"
            class="pointer-events-none absolute top-[590px] left-[535px] size-[290px] object-contain"
        />

        <section class="absolute top-[182px] left-[802px] h-[686px] w-[1006px]">
            <img
                :src="questAssets.clinicalPanel"
                alt=""
                class="pointer-events-none absolute inset-0 size-full object-contain"
            />
            <div class="absolute inset-x-0 top-[93px] flex flex-col">
                <h1
                    class="ml-[153px] w-[735px] text-center font-display text-[58px] font-bold text-quest-cream"
                >
                    MEET {{ chamber.patient_name.toUpperCase() }}
                </h1>
                <p
                    class="mt-[7px] ml-[148px] w-[745px] text-center text-[26px] font-semibold text-quest-mist"
                >
                    {{ chamber.condition_title }}
                </p>
                <ul class="mt-[30px] ml-[148px] flex w-[710px] flex-col">
                    <li
                        v-for="symptom in chamber.symptoms"
                        :key="symptom"
                        class="min-h-[77px] text-[27px] text-quest-mist"
                    >
                        <span aria-hidden="true">•&nbsp;&nbsp;</span
                        >{{ symptom }}
                    </li>
                </ul>
            </div>
        </section>

        <Form
            v-bind="acknowledgeBriefing.form({ gameSession, chamber })"
            class="absolute top-[840px] left-[925px]"
            #default="{ processing }"
        >
            <GoldButton
                label="CREATE THE CARE PLAN"
                :width="790"
                :disabled="processing"
            />
        </Form>
    </GameStage>
</template>
