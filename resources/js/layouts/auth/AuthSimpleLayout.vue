<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="relative flex min-h-svh flex-col items-center justify-center gap-6 overflow-hidden bg-background p-6 md:p-10"
    >
        <div
            class="pointer-events-none absolute -top-32 left-1/2 size-96 -translate-x-1/2 rounded-full bg-indigo-500/10 blur-3xl dark:bg-indigo-500/15"
        />

        <div class="relative w-full max-w-md">
            <div class="flex flex-col gap-6">
                <div class="flex flex-col items-center gap-3 text-center">
                    <Link
                        :href="home()"
                        class="flex items-center gap-2.5 font-semibold"
                    >
                        <div
                            class="flex size-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 text-white shadow-sm"
                        >
                            <AppLogoIcon class="size-5 text-white" />
                        </div>
                        <span class="text-lg font-bold tracking-tight"
                            >BookShelf</span
                        >
                    </Link>

                    <div class="space-y-1.5">
                        <h1 class="text-xl font-semibold tracking-tight">
                            {{ title }}
                        </h1>
                        <p class="text-sm text-muted-foreground">
                            {{ description }}
                        </p>
                    </div>
                </div>

                <div
                    class="rounded-2xl border border-border/80 bg-card p-6 shadow-sm sm:p-8"
                >
                    <slot />
                </div>
            </div>
        </div>
    </div>
</template>
