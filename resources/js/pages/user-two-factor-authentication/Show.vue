<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { ShieldCheck } from 'lucide-vue-next';
import { onUnmounted, ref } from 'vue';
import Heading from '@/components/Heading.vue';
import TwoFactorRecoveryCodes from '@/components/TwoFactorRecoveryCodes.vue';
import TwoFactorSetupModal from '@/components/TwoFactorSetupModal.vue';
import { Button } from '@/components/ui/button';
import { useTwoFactorAuth } from '@/composables/useTwoFactorAuth';
import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { disable, enable, show } from '@/routes/two-factor';
import type { BreadcrumbItem } from '@/types';

type Props = {
    canManageTwoFactor?: boolean;
    requiresConfirmation?: boolean;
    twoFactorEnabled?: boolean;
};

withDefaults(defineProps<Props>(), {
    canManageTwoFactor: false,
    requiresConfirmation: false,
    twoFactorEnabled: false,
});

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Two-Factor Authentication',
        href: show.url(),
    },
];

const { hasSetupData, clearTwoFactorAuthData } = useTwoFactorAuth();
const showSetupModal = ref<boolean>(false);

onUnmounted(() => {
    clearTwoFactorAuthData();
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head title="Two-Factor Authentication" />

        <h1 class="sr-only">Two-Factor Authentication Settings</h1>

        <SettingsLayout>
            <div v-if="canManageTwoFactor" class="space-y-10">
                <Heading
                    variant="small"
                    title="Two-Factor Authentication"
                    description="Secure your account with an additional layer of verification"
                />

                <div
                    class="relative overflow-hidden rounded-2xl border border-black/5 dark:border-white/10 bg-black/5 dark:bg-white/5 p-8 md:p-12 transition-all duration-500"
                    :class="twoFactorEnabled ? 'border-emerald-500/20 bg-emerald-500/5' : 'border-amber-500/20 bg-amber-500/5'"
                >
                    <!-- Textured Accents -->
                    <div class="absolute inset-0 z-0 bg-mesh-editorial opacity-[0.03] pointer-events-none"></div>
                    <div class="absolute inset-0 z-0 bg-grain opacity-[0.02] pointer-events-none"></div>

                    <div class="relative z-10 flex flex-col items-center text-center space-y-6">
                        <div 
                            class="flex h-16 w-16 items-center justify-center rounded-2xl shadow-lg transition-transform hover:scale-110"
                            :class="twoFactorEnabled ? 'bg-emerald-500 text-white' : 'bg-amber-500 text-white'"
                        >
                            <ShieldCheck v-if="twoFactorEnabled" class="size-8" />
                            <component :is="ShieldCheck" v-else class="size-8 opacity-50 capitalize" />
                        </div>

                        <div class="space-y-2">
                            <h2 class="font-display text-2xl font-bold tracking-tight">
                                {{ twoFactorEnabled ? '2FA is active' : '2FA is disabled' }}
                            </h2>
                            <p class="mx-auto max-w-sm text-sm text-muted-foreground leading-relaxed">
                                {{ twoFactorEnabled 
                                    ? 'Your account is protected with a secure, random pin retrieved from your TOTP application.' 
                                    : 'Add an extra layer of security to your account by requiring a secure pin during login.' 
                                }}
                            </p>
                        </div>

                        <div class="pt-4">
                            <template v-if="!twoFactorEnabled">
                                <Button
                                    v-if="hasSetupData"
                                    @click="showSetupModal = true"
                                    class="font-display font-bold px-8 py-6 rounded-xl"
                                >
                                    <ShieldCheck class="mr-2" />
                                    Continue Setup
                                </Button>
                                <Form
                                    v-else
                                    v-bind="enable.form()"
                                    @success="showSetupModal = true"
                                    #default="{ processing }"
                                >
                                    <Button 
                                        type="submit" 
                                        :disabled="processing"
                                        class="font-display font-bold px-8 py-6 rounded-xl shadow-lg hover:shadow-xl transition-all"
                                    >
                                        Activate Protection
                                    </Button>
                                </Form>
                            </template>

                            <template v-else>
                                <div class="flex flex-col items-center gap-6">
                                    <Form v-bind="disable.form()" #default="{ processing }">
                                        <Button
                                            variant="outline"
                                            type="submit"
                                            :disabled="processing"
                                            class="font-display font-medium px-6 py-4 rounded-lg border-destructive/20 text-destructive hover:bg-destructive/5"
                                        >
                                            Deactivate 2FA
                                        </Button>
                                    </Form>

                                    <Separator class="w-12 opacity-50" />

                                    <TwoFactorRecoveryCodes />
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <TwoFactorSetupModal
                    v-model:isOpen="showSetupModal"
                    :requiresConfirmation="requiresConfirmation"
                    :twoFactorEnabled="twoFactorEnabled"
                />
            </div>
        </SettingsLayout>
    </AppLayout>
</template>
