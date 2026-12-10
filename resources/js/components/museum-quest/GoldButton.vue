<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { questAssets } from '@/lib/museum-quest';

withDefaults(
    defineProps<{
        label: string;
        width?: number;
        href?: string;
        type?: 'button' | 'submit';
        disabled?: boolean;
    }>(),
    { width: 700, href: undefined, type: 'submit', disabled: false },
);
</script>

<template>
    <component
        :is="href ? Link : 'button'"
        :href="href"
        :type="href ? undefined : type"
        :disabled="href ? undefined : disabled"
        class="relative flex h-[180px] shrink-0 cursor-pointer items-center justify-center pt-[18px] transition duration-200 hover:brightness-110 active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-60 disabled:grayscale-[40%] disabled:hover:brightness-100"
        :style="{ width: `${width}px` }"
    >
        <img
            :src="questAssets.goldCta"
            alt=""
            class="pointer-events-none absolute inset-0 size-full object-contain"
        />
        <span
            class="relative font-display text-[36px] font-bold text-quest-ink"
        >
            {{ label }}
        </span>
    </component>
</template>
