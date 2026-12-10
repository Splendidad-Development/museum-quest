<script setup lang="ts">
import { questAssets } from '@/lib/museum-quest';

const props = withDefaults(
    defineProps<{
        name: string;
        stationImage: string;
        orbImage: string;
        plaqueTop?: number;
        min?: number;
        max?: number;
    }>(),
    { plaqueTop: 435, min: 0, max: 9 },
);

const amount = defineModel<number>({ required: true });

function increase(): void {
    amount.value = Math.min(props.max, amount.value + 1);
}

function decrease(): void {
    amount.value = Math.max(props.min, amount.value - 1);
}
</script>

<template>
    <div class="relative h-[556px] w-[460px] shrink-0">
        <img
            :src="stationImage"
            alt=""
            class="pointer-events-none absolute top-0 left-0 h-[535px] w-[460px] object-contain"
        />
        <img
            :src="orbImage"
            alt=""
            class="pointer-events-none absolute top-[32px] left-[112px] h-[185px] w-[236px] object-contain"
        />

        <div
            class="absolute top-[222px] left-1/2 flex w-[125px] -translate-x-1/2 flex-col items-center"
        >
            <button
                type="button"
                class="relative flex h-[54px] w-[95px] cursor-pointer items-center justify-center text-[48px] leading-none font-bold text-quest-mist transition before:absolute before:-inset-x-[50px] before:-inset-y-[24px] hover:text-quest-cream active:scale-90 disabled:cursor-not-allowed disabled:opacity-30"
                :aria-label="`Increase ${name.toLowerCase()}`"
                :disabled="amount >= max"
                @click="increase"
            >
                +
            </button>
            <output
                class="h-[74px] font-display text-[65px] leading-[74px] font-bold text-quest-cream"
                :aria-label="`${name.toLowerCase()} amount`"
                aria-live="polite"
            >
                {{ amount }}
            </output>
            <button
                type="button"
                class="relative flex h-[54px] w-[95px] cursor-pointer items-center justify-center text-[48px] leading-none font-bold text-quest-mist transition before:absolute before:-inset-x-[50px] before:-inset-y-[24px] hover:text-quest-cream active:scale-90 disabled:cursor-not-allowed disabled:opacity-30"
                :aria-label="`Decrease ${name.toLowerCase()}`"
                :disabled="amount <= min"
                @click="decrease"
            >
                −
            </button>
        </div>

        <div
            class="absolute left-[58px] h-[100px] w-[345px]"
            :style="{ top: `${plaqueTop}px` }"
        >
            <img
                :src="questAssets.namePlaque"
                alt=""
                class="pointer-events-none absolute inset-0 size-full object-contain"
            />
            <p
                class="absolute top-[29px] left-1/2 w-[310px] -translate-x-1/2 text-center font-display text-[25px] font-bold text-quest-mist"
            >
                {{ name }}
            </p>
        </div>
    </div>
</template>
