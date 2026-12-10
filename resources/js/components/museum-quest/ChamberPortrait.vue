<script setup lang="ts">
import { computed } from 'vue';
import { questAssets } from '@/lib/museum-quest';
import type { ArchVariant } from '@/types';

const props = defineProps<{
    characterImage: string;
    patientName: string;
    variant: ArchVariant;
}>();

const glowColor = computed(
    () =>
        ({ blue: '#003cff', green: '#08fb00b3', red: '#fb0000b3' })[
            props.variant
        ],
);
</script>

<template>
    <div class="relative h-[446px] w-[500px]">
        <img
            :src="questAssets.arches[variant]"
            alt=""
            class="pointer-events-none absolute top-0 left-[20px] h-[446px] w-[458px] object-contain"
            :style="{ filter: `drop-shadow(0 4px 45px ${glowColor})` }"
        />
        <img
            :src="characterImage"
            :alt="patientName"
            class="pointer-events-none absolute top-[93px] left-1/2 h-[340px] w-[340px] -translate-x-1/2 object-contain object-bottom"
        />
    </div>
</template>
