<script setup lang="ts">
defineProps<{
    eyebrow: string;
    title: string;
    subtitle: string;
    hasError?: boolean;
}>();
</script>

<template>
    <header
        class="absolute inset-x-0 top-[120px] flex flex-col items-center text-center"
    >
        <p
            class="h-[44px] text-[23px] font-semibold whitespace-pre text-quest-gold"
        >
            {{ eyebrow }}
        </p>
        <h1
            class="h-[96px] font-display text-[63px] font-bold text-quest-cream"
        >
            {{ title }}
        </h1>
        <p
            class="text-[29px]"
            :class="hasError ? 'text-quest-danger' : 'text-quest-mist'"
            :role="hasError ? 'alert' : undefined"
        >
            {{ subtitle }}
        </p>
    </header>
</template>
