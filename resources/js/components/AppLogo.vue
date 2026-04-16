<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
</script>

<template>
    <div
        class="flex aspect-square size-8 items-center justify-center rounded-lg bg-black dark:bg-white text-white dark:text-black transition-transform group-hover:scale-110"
    >
        <AppLogoIcon class="size-5 fill-current" />
    </div>
    <div class="ml-1 grid flex-1 text-left">
        <span class="truncate font-display text-xl font-bold tracking-tight leading-none"
            >FLORID</span
        >
    </div>
</template>
