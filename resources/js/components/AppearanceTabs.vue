<script setup lang="ts">
import { Monitor, Moon, Sun } from 'lucide-vue-next';
import { useAppearance } from '@/composables/useAppearance';

const { appearance, updateAppearance } = useAppearance();

const tabs = [
    { value: 'light', Icon: Sun, label: 'Light' },
    { value: 'dark', Icon: Moon, label: 'Dark' },
    { value: 'system', Icon: Monitor, label: 'System' },
] as const;
</script>

<template>
    <div
        class="relative inline-flex gap-1 rounded-xl bg-black/5 p-1 dark:bg-white/5 backdrop-blur-sm overflow-hidden border border-black/5 dark:border-white/5"
    >
        <!-- Textured Background Accent -->
        <div class="absolute inset-0 z-0 bg-mesh-editorial opacity-[0.03] pointer-events-none"></div>
        <div class="absolute inset-0 z-0 bg-grain opacity-[0.02] pointer-events-none"></div>

        <button
            v-for="{ value, Icon, label } in tabs"
            :key="value"
            @click="updateAppearance(value)"
            :class="[
                'relative z-10 flex items-center rounded-lg px-4 py-2 transition-all duration-300 font-display',
                appearance === value
                    ? 'bg-white shadow-xl text-black dark:bg-white dark:text-black font-bold scale-[1.02]'
                    : 'text-muted-foreground hover:bg-black/5 hover:text-foreground dark:hover:bg-white/5',
            ]"
        >
            <component :is="Icon" class="-ml-1 h-4 w-4" />
            <span class="ml-2 text-sm tracking-tight font-medium">{{ label }}</span>
        </button>
    </div>
</template>
