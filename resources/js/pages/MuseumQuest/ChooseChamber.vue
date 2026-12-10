<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { store as enterChamber } from '@/actions/App/Http/Controllers/GameChamberController';
import ChamberPortrait from '@/components/museum-quest/ChamberPortrait.vue';
import GameStage from '@/components/museum-quest/GameStage.vue';
import ScreenHeading from '@/components/museum-quest/ScreenHeading.vue';
import type { ArchVariant, ChamberOption, GameSessionReference } from '@/types';

defineProps<{
    gameSession: GameSessionReference;
    chambers: ChamberOption[];
}>();

function archVariant(chamber: ChamberOption): ArchVariant {
    if (chamber.status !== 'completed') {
        return 'blue';
    }

    return chamber.is_correct ? 'green' : 'red';
}
</script>

<template>
    <Head title="Choose a Chamber" />

    <GameStage>
        <ScreenHeading
            eyebrow="THE QUEST BEGINS"
            title="CHOOSE A CHAMBER"
            subtitle="Explore each patient case to build the right care plan."
        />

        <div
            class="absolute inset-x-0 top-[370px] flex justify-center gap-[60px]"
        >
            <Form
                v-for="chamber in chambers"
                :key="chamber.slug"
                v-bind="enterChamber.form({ gameSession, chamber })"
                #default="{ processing }"
            >
                <button
                    type="submit"
                    class="group relative flex h-[507px] w-[500px] cursor-pointer flex-col transition duration-200 disabled:cursor-default"
                    :disabled="processing || chamber.status === 'completed'"
                    :aria-label="`Chamber ${chamber.position}: ${chamber.patient_name}`"
                >
                    <ChamberPortrait
                        :character-image="chamber.character_image"
                        :patient-name="chamber.patient_name"
                        :variant="archVariant(chamber)"
                        class="transition duration-300 group-enabled:group-hover:-translate-y-2"
                    />
                    <div
                        class="absolute top-[412px] left-0 flex h-[95px] w-[500px] flex-col items-center rounded-[15px] bg-quest-ink/82 pt-[6px]"
                    >
                        <p
                            class="font-display text-[29px] font-bold whitespace-pre text-quest-cream"
                        >
                            {{
                                `CHAMBER ${chamber.position}  ·  ${chamber.patient_name.toUpperCase()}`
                            }}
                        </p>
                        <p class="mt-[5px] text-[21px] font-semibold">
                            <span
                                v-if="chamber.status === 'completed'"
                                :class="
                                    chamber.is_correct
                                        ? 'text-quest-success'
                                        : 'text-quest-danger'
                                "
                            >
                                {{
                                    chamber.is_correct
                                        ? '✓ CORRECT'
                                        : '! NOT QUITE'
                                }}
                            </span>
                            <span v-else class="text-quest-mist">
                                {{ chamber.condition_label }}
                            </span>
                        </p>
                    </div>
                </button>
            </Form>
        </div>

        <p
            class="absolute inset-x-0 top-[910px] text-center text-[25px] font-semibold text-quest-gold"
        >
            SELECT ANY CHAMBER TO BEGIN
        </p>
    </GameStage>
</template>
