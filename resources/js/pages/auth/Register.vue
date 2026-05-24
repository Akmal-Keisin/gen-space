<script setup lang="ts">
import InputError from '@/components/custom-ui/typography/InputError.vue';
import TextLink from '@/components/custom-ui/typography/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useTrans } from '@/composables/useTrans';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';

const { __ } = useTrans();

const form = useForm({
    name: '',
    username: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <AuthBase :title="__('auth_ui.register.heading')" :description="__('auth_ui.register.description')">
        <Head :title="__('auth_ui.register.title')" />

        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <div class="grid gap-6">
                <div class="grid gap-2">
                    <Label for="name">{{ __('auth_ui.register.label_name') }}</Label>
                    <Input
                        id="name"
                        type="text"
                        required
                        autofocus
                        :tabindex="1"
                        autocomplete="name"
                        v-model="form.name"
                        :placeholder="__('auth_ui.register.placeholder_name')"
                    />
                    <InputError :message="form.errors.name" />
                </div>

                <div class="grid gap-2">
                    <Label for="username">{{ __('auth_ui.register.label_username') }}</Label>
                    <Input
                        id="username"
                        type="text"
                        required
                        :tabindex="2"
                        autocomplete="username"
                        v-model="form.username"
                        :placeholder="__('auth_ui.register.placeholder_username')"
                    />
                    <InputError :message="form.errors.username" />
                </div>

                <div class="grid gap-2">
                    <Label for="password">{{ __('auth_ui.register.label_password') }}</Label>
                    <Input
                        id="password"
                        type="password"
                        required
                        :tabindex="3"
                        autocomplete="new-password"
                        v-model="form.password"
                        :placeholder="__('auth_ui.register.placeholder_password')"
                    />
                    <InputError :message="form.errors.password" />
                </div>

                <div class="grid gap-2">
                    <Label for="password_confirmation">{{ __('auth_ui.register.label_password_confirmation') }}</Label>
                    <Input
                        id="password_confirmation"
                        type="password"
                        required
                        :tabindex="4"
                        autocomplete="new-password"
                        v-model="form.password_confirmation"
                        :placeholder="__('auth_ui.register.placeholder_password_confirmation')"
                    />
                    <InputError :message="form.errors.password_confirmation" />
                </div>

                <Button type="submit" class="mt-2 w-full" tabindex="5" :disabled="form.processing">
                    <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                    {{ __('auth_ui.register.button_register') }}
                </Button>
            </div>

            <div class="text-center text-sm text-muted-foreground">
                {{ __('auth_ui.register.already_registered') }}
                <TextLink :href="route('login')" class="underline underline-offset-4" :tabindex="6">{{ __('auth_ui.register.log_in') }}</TextLink>
            </div>
        </form>
    </AuthBase>
</template>
