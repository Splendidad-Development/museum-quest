<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { preloadQuestAssets, questAssets } from '@/lib/museum-quest';
import DeviceNotices from './DeviceNotices.vue';

withDefaults(defineProps<{ dimmed?: boolean }>(), { dimmed: false });

const STAGE_WIDTH = 1920;
const STAGE_HEIGHT = 1080;

const playArea = ref<HTMLElement | null>(null);
const scale = ref(1);
const isMeasured = ref(false);

let resizeObserver: ResizeObserver | null = null;

/**
 * Scale the 1920×1080 design to the largest size that fits the visible area,
 * which excludes notches and rounded corners on phones and tablets.
 */
function fitStageToPlayArea(): void {
    if (!playArea.value) {
        return;
    }

    const { clientWidth, clientHeight } = playArea.value;

    if (clientWidth === 0 || clientHeight === 0) {
        return;
    }

    scale.value = Math.min(
        clientWidth / STAGE_WIDTH,
        clientHeight / STAGE_HEIGHT,
    );
    isMeasured.value = true;
}

onMounted(() => {
    fitStageToPlayArea();
    resizeObserver = new ResizeObserver(fitStageToPlayArea);

    if (playArea.value) {
        resizeObserver.observe(playArea.value);
    }

    preloadQuestAssets();
});

onBeforeUnmount(() => {
    resizeObserver?.disconnect();
});
</script>

<template>
    <div
        class="fixed inset-0 touch-manipulation overflow-hidden bg-quest-ink font-sans text-quest-mist select-none [-webkit-tap-highlight-color:transparent]"
    >
        <img
            :src="questAssets.museumHall"
            alt=""
            fetchpriority="high"
            class="pointer-events-none absolute inset-0 size-full object-cover"
        />
        <div v-if="dimmed" class="absolute inset-0 bg-black/50" />
        <div class="absolute inset-0 bg-quest-ink/35" />

        <div
            class="absolute inset-0 pt-[env(safe-area-inset-top)] pr-[env(safe-area-inset-right)] pb-[env(safe-area-inset-bottom)] pl-[env(safe-area-inset-left)]"
        >
            <div
                ref="playArea"
                class="flex size-full items-center justify-center"
            >
                <div
                    class="relative h-[1080px] w-[1920px] shrink-0"
                    :class="{ invisible: !isMeasured }"
                    :style="{ transform: `scale(${scale})` }"
                >
                    <p
                        class="absolute top-[22px] left-1/2 -translate-x-1/2 font-display text-[49px] font-bold text-quest-mist"
                    >
                        QV DERMCARE
                    </p>

                    <slot />
                </div>
            </div>
        </div>

        <DeviceNotices />
    </div>
</template>
