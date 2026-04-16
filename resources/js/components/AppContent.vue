<script setup lang="ts">
import { computed } from 'vue';
import { cn } from '@/lib/utils';
import { SidebarInset } from '@/components/ui/sidebar';
import type { AppVariant } from '@/types';

type Props = {
    variant?: AppVariant;
    class?: string;
};

const props = withDefaults(defineProps<Props>(), {
    variant: 'sidebar',
});
const className = computed(() => props.class);
</script>

<template>
    <SidebarInset v-if="props.variant === 'sidebar'" :class="cn('relative overflow-hidden', className)">
        <!-- Subtle Background Texture -->
        <div class="absolute inset-0 z-0 bg-grain opacity-[0.015] pointer-events-none"></div>
        <div class="relative z-10 flex flex-1 flex-col">
            <slot />
        </div>
    </SidebarInset>
    <main
        v-else
        :class="cn('mx-auto flex h-full w-full max-w-7xl flex-1 flex-col gap-4 rounded-xl relative overflow-hidden', className)"
    >
        <!-- Subtle Background Texture -->
        <div class="absolute inset-0 z-0 bg-grain opacity-[0.015] pointer-events-none"></div>
        <div class="relative z-10 flex flex-1 flex-col">
            <slot />
        </div>
    </main>
</template>
