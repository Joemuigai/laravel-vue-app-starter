<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import PasswordController from '@/actions/App/Http/Controllers/UserPasswordController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { edit } from '@/routes/password';
import type { BreadcrumbItem } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Password settings',
        href: edit(),
    },
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head title="Password settings" />

        <h1 class="sr-only">Password settings</h1>

        <SettingsLayout>
            <div class="space-y-8">
                <Heading
                    variant="small"
                    title="Security Credentials"
                    description="Ensure your account is using a long, random password to stay secure"
                />

                <Form
                    v-bind="PasswordController.update.form()"
                    :options="{
                        preserveScroll: true,
                    }"
                    reset-on-success
                    :reset-on-error="[
                        'password',
                        'password_confirmation',
                        'current_password',
                    ]"
                    class="space-y-8"
                    v-slot="{ errors, processing, recentlySuccessful }"
                >
                    <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
                        <div class="space-y-6">
                            <h3 class="font-display text-sm font-semibold tracking-[0.1em] uppercase text-muted-foreground/80">
                                Authentication
                            </h3>
                            <div class="grid gap-2">
                                <Label for="current_password">Current password</Label>
                                <PasswordInput
                                    id="current_password"
                                    name="current_password"
                                    class="mt-1 block w-full"
                                    autocomplete="current-password"
                                    placeholder="Confirm your identity"
                                />
                                <InputError :message="errors.current_password" />
                            </div>
                        </div>

                        <div class="space-y-6">
                            <h3 class="font-display text-sm font-semibold tracking-[0.1em] uppercase text-muted-foreground/80">
                                Configuration
                            </h3>
                            <div class="grid gap-4">
                                <div class="grid gap-2">
                                    <Label for="password">New password</Label>
                                    <PasswordInput
                                        id="password"
                                        name="password"
                                        class="mt-1 block w-full"
                                        autocomplete="new-password"
                                        placeholder="Min. 8 characters"
                                    />
                                    <InputError :message="errors.password" />
                                </div>

                                <div class="grid gap-2">
                                    <Label for="password_confirmation">Confirm password</Label>
                                    <PasswordInput
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        class="mt-1 block w-full"
                                        autocomplete="new-password"
                                        placeholder="Confirm new password"
                                    />
                                    <InputError :message="errors.password_confirmation" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 pt-4">
                        <Button
                            :disabled="processing"
                            data-test="update-password-button"
                            class="font-display font-bold px-8 transition-transform hover:scale-105 active:scale-95"
                        >
                            Update Password
                        </Button>

                        <Transition
                            enter-active-class="transition ease-in-out duration-300"
                            enter-from-class="opacity-0 translate-x-1"
                            leave-active-class="transition ease-in-out duration-300"
                            leave-to-class="opacity-0 -translate-x-1"
                        >
                            <p
                                v-show="recentlySuccessful"
                                class="text-sm font-medium text-emerald-600 dark:text-emerald-400"
                            >
                                Password updated successfully
                            </p>
                        </Transition>
                    </div>
                </Form>
            </div>
        </SettingsLayout>
    </AppLayout>
</template>
