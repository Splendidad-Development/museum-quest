<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { store as startGame } from '@/actions/App/Http/Controllers/GameSessionController';
import GameStage from '@/components/museum-quest/GameStage.vue';
import GoldButton from '@/components/museum-quest/GoldButton.vue';
</script>

<template>
    <Head title="The Architecture of Skin" />

    <GameStage dimmed>
        <section
            class="absolute top-[265px] left-1/2 flex w-[1100px] -translate-x-1/2 flex-col items-center gap-[30px] text-center"
        >
            <p class="text-[27px] font-semibold text-quest-gold">
                THE THREE-CHAMBER HCP QUEST
            </p>
            <h1
                class="font-display text-[96px] leading-[1.15] font-bold text-quest-cream"
            >
                THE ARCHITECTURE<br />OF SKIN
            </h1>
            <p class="text-[36px] text-quest-mist">
                Explore. Unlock. Build the right care plan.
            </p>
            <p class="w-[980px] text-[31px] text-quest-steel">
                Three eczema scenarios. One barrier code.<br />Three levels of
                care.
            </p>

            <Form v-bind="startGame.form()" #default="{ processing }">
                <GoldButton
                    label="START GAME"
                    :width="610"
                    :disabled="processing"
                />
            </Form>
        </section>
    </GameStage>
</template>
