<script setup lang="ts">
import { cn } from '@/lib/utils';

type Props = {
    title: string;
    description?: string;
    variant?: 'default' | 'small';
};

withDefaults(defineProps<Props>(), {
    variant: 'default',
});
</script>

<template>
    <header :class="variant === 'small' ? '' : 'mb-8 space-y-0.5'">
        <h2
            :class="
                cn(
                    'font-display tracking-tight text-foreground',
                    variant === 'small' ? 'mb-0.5 text-base font-semibold' : 'text-3xl font-bold tracking-tighter'
                )
            "
        >
            {{ title }}
        </h2>
        <p v-if="description" class="text-sm text-muted-foreground">
            {{ description }}
        </p>
    </header>
</template>
