<script setup lang="ts">
import { nextTick, onBeforeUnmount, onMounted, ref } from 'vue';

/** Phones have a shortest screen side under this; iPads and tablets are 600px and up. */
const PHONE_MAX_SHORT_SIDE = 600;
const DISMISSED_KEY = 'museum-quest:mobile-notice-dismissed';

const isPhoneNoticeOpen = ref(false);
const isRotatePromptVisible = ref(false);
const continueButton = ref<HTMLButtonElement | null>(null);

let touchQuery: MediaQueryList | null = null;
let portraitQuery: MediaQueryList | null = null;

function isTouchDevice(): boolean {
    return touchQuery?.matches ?? false;
}

function isPhone(): boolean {
    const shortestSide = Math.min(window.screen.width, window.screen.height);

    return isTouchDevice() && shortestSide < PHONE_MAX_SHORT_SIDE;
}

function updateRotatePrompt(): void {
    isRotatePromptVisible.value =
        isTouchDevice() && (portraitQuery?.matches ?? false);
}

function dismissPhoneNotice(): void {
    isPhoneNoticeOpen.value = false;
    window.sessionStorage.setItem(DISMISSED_KEY, '1');
}

onMounted(() => {
    touchQuery = window.matchMedia('(pointer: coarse)');
    portraitQuery = window.matchMedia('(orientation: portrait)');

    updateRotatePrompt();
    touchQuery.addEventListener('change', updateRotatePrompt);
    portraitQuery.addEventListener('change', updateRotatePrompt);

    if (isPhone() && window.sessionStorage.getItem(DISMISSED_KEY) === null) {
        isPhoneNoticeOpen.value = true;
        void nextTick(() => continueButton.value?.focus());
    }
});

onBeforeUnmount(() => {
    touchQuery?.removeEventListener('change', updateRotatePrompt);
    portraitQuery?.removeEventListener('change', updateRotatePrompt);
});
</script>

<template>
    <div>
        <div
            v-if="isRotatePromptVisible"
            role="status"
            class="fixed inset-0 z-40 flex flex-col items-center justify-center gap-6 bg-quest-ink/95 p-8 text-center"
        >
            <div
                aria-hidden="true"
                class="h-20 w-12 animate-[quest-rotate_2.4s_ease-in-out_infinite] rounded-xl border-4 border-quest-gold"
            />
            <p class="font-display text-2xl font-bold text-quest-cream">
                Rotate your device
            </p>
            <p class="max-w-xs text-base text-quest-mist">
                The Architecture of Skin is played in landscape. Turn your
                device sideways to continue.
            </p>
        </div>

        <div
            v-if="isPhoneNoticeOpen"
            class="fixed inset-0 z-50 flex items-center justify-center bg-quest-ink/85 p-6"
        >
            <section
                role="alertdialog"
                aria-modal="true"
                aria-labelledby="phone-notice-title"
                aria-describedby="phone-notice-body"
                class="w-full max-w-sm rounded-2xl bg-quest-ink p-6 text-center ring-1 ring-quest-gold/60"
            >
                <h2
                    id="phone-notice-title"
                    class="font-display text-xl font-bold text-quest-cream"
                >
                    Best on a bigger screen
                </h2>
                <p id="phone-notice-body" class="mt-3 text-sm text-quest-mist">
                    For the best experience, play on a desktop computer or an
                    iPad/tablet. You can still play on this phone in landscape.
                </p>
                <button
                    ref="continueButton"
                    type="button"
                    class="mt-5 w-full cursor-pointer rounded-lg bg-quest-gold px-4 py-3 font-semibold text-quest-ink"
                    @click="dismissPhoneNotice"
                >
                    Continue anyway
                </button>
            </section>
        </div>
    </div>
</template>
