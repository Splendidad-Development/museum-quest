<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { show as download } from '@/actions/App/Http/Controllers/ExportDownloadController';
import {
    destroy as lockExport,
    store as unlockExport,
} from '@/actions/App/Http/Controllers/ExportUnlockController';

defineProps<{
    isUnlocked: boolean;
    summary: {
        total_sessions: number;
        completed_sessions: number;
    } | null;
}>();

const formats = [
    { format: 'xlsx', label: 'Download Excel (.xlsx)' },
    { format: 'pdf', label: 'Download PDF (.pdf)' },
] as const;
</script>

<template>
    <Head title="Export results" />

    <main
        class="flex min-h-screen items-center justify-center bg-quest-ink p-6 font-sans text-quest-mist"
    >
        <section
            class="w-full max-w-md rounded-2xl bg-white/5 p-8 ring-1 ring-white/10"
        >
            <p class="text-sm font-semibold text-quest-gold">
                QV DERMCARE · MUSEUM QUEST
            </p>
            <h1 class="mt-2 font-display text-3xl font-bold text-quest-cream">
                Export results
            </h1>

            <Form
                v-if="!isUnlocked"
                v-bind="unlockExport.form()"
                class="mt-6 flex flex-col gap-4"
                reset-on-error
                #default="{ errors, processing }"
            >
                <label class="flex flex-col gap-2 text-sm font-semibold">
                    Password
                    <input
                        v-focus
                        type="password"
                        name="password"
                        autocomplete="current-password"
                        required
                        class="rounded-lg bg-quest-ink px-4 py-3 text-base font-normal ring-1 ring-white/20 outline-none focus:ring-2 focus:ring-quest-gold"
                        :aria-invalid="Boolean(errors.password)"
                        aria-describedby="password-error"
                    />
                </label>
                <p
                    v-if="errors.password"
                    id="password-error"
                    role="alert"
                    class="text-sm text-quest-danger"
                >
                    {{ errors.password }}
                </p>
                <button
                    type="submit"
                    :disabled="processing"
                    class="cursor-pointer rounded-lg bg-quest-gold px-4 py-3 font-semibold text-quest-ink transition hover:brightness-110 disabled:cursor-not-allowed disabled:opacity-60"
                >
                    Unlock
                </button>
            </Form>

            <div v-else class="mt-6 flex flex-col gap-4">
                <p v-if="summary" class="text-quest-steel">
                    {{ summary.total_sessions }} game sessions ·
                    {{ summary.completed_sessions }} completed
                </p>

                <a
                    v-for="option in formats"
                    :key="option.format"
                    :href="download.url(option.format)"
                    class="rounded-lg bg-quest-gold px-4 py-3 text-center font-semibold text-quest-ink transition hover:brightness-110"
                >
                    {{ option.label }}
                </a>

                <Form v-bind="lockExport.form()">
                    <button
                        type="submit"
                        class="w-full cursor-pointer rounded-lg px-4 py-3 text-sm font-semibold text-quest-steel ring-1 ring-white/20 transition hover:text-quest-mist"
                    >
                        Lock
                    </button>
                </Form>
            </div>
        </section>
    </main>
</template>
