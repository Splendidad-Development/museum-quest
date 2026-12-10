<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { questAssets } from '@/lib/museum-quest';

withDefaults(defineProps<{ dimmed?: boolean }>(), { dimmed: false });

const STAGE_WIDTH = 1920;
const STAGE_HEIGHT = 1080;

const scale = ref(1);
const isMeasured = ref(false);

function fitStageToViewport(): void {
    scale.value = Math.min(
        window.innerWidth / STAGE_WIDTH,
        window.innerHeight / STAGE_HEIGHT,
    );
    isMeasured.value = true;
}

onMounted(() => {
    fitStageToViewport();
    window.addEventListener('resize', fitStageToViewport);
});

onBeforeUnmount(() => {
    window.removeEventListener('resize', fitStageToViewport);
});
</script>

<template>
    <div
        class="fixed inset-0 flex items-center justify-center overflow-hidden bg-quest-ink font-sans text-quest-mist select-none"
    >
        <div
            class="relative h-[1080px] w-[1920px] shrink-0 overflow-hidden"
            :class="{ invisible: !isMeasured }"
            :style="{ transform: `scale(${scale})` }"
        >
            <img
                :src="questAssets.museumHall"
                alt=""
                class="pointer-events-none absolute inset-0 size-full object-cover"
            />
            <div v-if="dimmed" class="absolute inset-0 bg-black/50" />
            <div class="absolute inset-0 bg-quest-ink/35" />

            <p
                class="absolute top-[22px] left-1/2 -translate-x-1/2 font-display text-[49px] font-bold text-quest-mist"
            >
                QV DERMCARE
            </p>

            <slot />
        </div>
    </div>
</template>
