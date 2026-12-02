<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
</script>

<template>
    <div
        class="flex aspect-square size-8 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-600 to-violet-600 text-white shadow-xs"
    >
        <AppLogoIcon class="size-4.5 text-white" />
    </div>
    <div class="ml-1.5 grid flex-1 text-left text-sm leading-tight">
        <span class="truncate font-semibold tracking-tight">BookShelf</span>
        <span class="truncate text-[11px] text-muted-foreground"
            >Library Hub</span
        >
    </div>
</template>
