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
    <div class="flex min-h-svh flex-col md:flex-row bg-background">
        <!-- Visual Stage (Left) -->
        <div class="relative hidden w-1/2 flex-col justify-between overflow-hidden p-12 md:flex bg-mesh-editorial">
            <!-- Grain Texture Overlay -->
            <div class="absolute inset-0 z-0 bg-grain opacity-[0.03] pointer-events-none"></div>
            
            <!-- Branding -->
            <div class="relative z-10">
                <Link :href="home()" class="flex items-center gap-2 group">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-black/5 backdrop-blur-md dark:bg-white/10 transition-transform group-hover:scale-110">
                        <AppLogoIcon class="size-7 fill-current text-black dark:text-white" />
                    </div>
                    <span class="text-xl font-display font-bold tracking-tight text-black dark:text-white">FLORID</span>
                </Link>
            </div>

            <!-- Conceptual Messaging -->
            <div class="relative z-10 mt-auto max-w-lg">
                <blockquote class="space-y-4">
                    <p class="text-3xl font-display font-medium leading-tight text-black/80 dark:text-white/90 drop-shadow-sm">
                        "Design is not just what it looks like and feels like. Design is how it works."
                    </p>
                    <footer class="text-sm font-medium tracking-widest uppercase text-black/50 dark:text-white/60">
                        Editorial Experience &mdash; v1.0
                    </footer>
                </blockquote>
            </div>

            <!-- Decorative Mesh elements or glass card -->
            <div class="absolute -bottom-24 -left-20 h-64 w-64 rounded-full bg-primary/10 blur-3xl"></div>
        </div>

        <!-- Form Side (Right) -->
        <div class="flex flex-1 flex-col items-center justify-center bg-background px-6 py-12 md:px-16 lg:px-24">
            <!-- Mobile Logo (Only visible on small screens) -->
            <div class="mb-12 flex items-center gap-2 md:hidden animate-reveal">
                <AppLogoIcon class="size-8 fill-current text-foreground" />
                <span class="text-xl font-display font-bold tracking-tight">FLORID</span>
            </div>

            <div class="mx-auto w-full max-w-100">
                <div class="mb-10 flex flex-col gap-3 text-left">
                    <h1 class="text-4xl font-display font-semibold tracking-tight animate-reveal [animation-delay:100ms]">
                        {{ title }}
                    </h1>
                    <p class="text-base text-muted-foreground animate-reveal [animation-delay:200ms]">
                        {{ description }}
                    </p>
                </div>

                <div class="animate-reveal [animation-delay:300ms]">
                    <slot />
                </div>
            </div>

            <!-- Footer area -->
            <footer class="mt-12 text-center text-xs text-muted-foreground animate-reveal [animation-delay:400ms]">
                &copy; {{ new Date().getFullYear() }} FLORID Platform. All rights reserved.
            </footer>
        </div>
    </div>
</template>
