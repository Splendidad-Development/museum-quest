<script setup lang="ts">
import { padPosition } from '@/lib/museum-quest';
import type { Regimen } from '@/types';
import ProductPackshots from './ProductPackshots.vue';

defineProps<{ regimen: Regimen; selected: boolean }>();

defineEmits<{ select: [] }>();
</script>

<template>
    <button
        type="button"
        role="radio"
        :aria-checked="selected"
        class="relative h-[510px] w-[420px] shrink-0 cursor-pointer rounded-[26px] bg-quest-ink/86 p-[13px] text-center transition duration-200 outline-none hover:-translate-y-1 focus-visible:ring-4 focus-visible:ring-quest-cream"
        :class="
            selected
                ? 'shadow-[0_0_60px_0_#edb05799] ring-4 ring-quest-gold'
                : 'ring-1 ring-white/5'
        "
        @click="$emit('select')"
    >
        <div
            class="flex size-full flex-col items-center rounded-[20px] bg-quest-ink/34 px-[17px] pt-[52px]"
        >
            <ProductPackshots
                :images="regimen.product_images"
                :alt="regimen.full_name"
                :width="regimen.product_images.length > 1 ? 160 : 208"
                :height="270"
            />
            <p
                class="mt-[17px] font-display text-[27px] font-bold whitespace-pre text-quest-gold"
            >
                {{ `${padPosition(regimen.position)}  ${regimen.brand_label}` }}
            </p>
            <p class="mt-[9px] text-[23px] font-semibold text-quest-mist">
                {{ regimen.name }}
            </p>
        </div>
    </button>
</template>
