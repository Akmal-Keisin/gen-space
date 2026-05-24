<script setup lang="ts">
import InputError from '@/components/custom-ui/typography/InputError.vue';
import TextLink from '@/components/custom-ui/typography/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useTrans } from '@/composables/useTrans';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';

defineProps<{
    status?: string;
}>();

const { __ } = useTrans();

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <AuthLayout :title="__('auth_ui.forgot_password.title')" :description="__('auth_ui.forgot_password.description')">
        <Head :title="__('auth_ui.forgot_password.title')" />

        <div v-if="status" class="mb-4 text-center text-sm font-medium text-green-600">
            {{ status }}
        </div>

        <div class="space-y-6">
            <form @submit.prevent="submit">
                <div class="grid gap-2">
                    <Label for="email">{{ __('auth_ui.forgot_password.label_email') }}</Label>
                    <Input
                        id="email"
                        type="email"
                        name="email"
                        autocomplete="off"
                        v-model="form.email"
                        autofocus
                        :placeholder="__('auth_ui.forgot_password.placeholder_email')"
                    />
                    <InputError :message="form.errors.email" />
                </div>

                <div class="my-6 flex items-center justify-start">
                    <Button class="w-full" :disabled="form.processing">
                        <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                        {{ __('auth_ui.forgot_password.button_send') }}
                    </Button>
                </div>
            </form>

            <div class="space-x-1 text-center text-sm text-muted-foreground">
                <span>{{ __('auth_ui.forgot_password.return_to') }}</span>
                <TextLink :href="route('login')">{{ __('auth_ui.forgot_password.log_in') }}</TextLink>
            </div>
        </div>
    </AuthLayout>
</template>
