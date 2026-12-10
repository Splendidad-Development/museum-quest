<script setup lang="ts">
withDefaults(
    defineProps<{
        images: string[];
        alt: string;
        width: number;
        height: number;
        gap?: number;
    }>(),
    { gap: 6 },
);
</script>

<template>
    <div class="flex items-end justify-center" :style="{ gap: `${gap}px` }">
        <img
            v-for="image in images"
            :key="image"
            :src="image"
            :alt="alt"
            class="pointer-events-none shrink-0 object-contain"
            :style="{ width: `${width}px`, height: `${height}px` }"
        />
    </div>
</template>
