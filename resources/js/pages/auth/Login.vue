<script setup lang="ts">
import InputError from '@/components/custom-ui/typography/InputError.vue';
import TextLink from '@/components/custom-ui/typography/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useTrans } from '@/composables/useTrans';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();

const { __ } = useTrans();

const form = useForm({
    username: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <AuthBase :title="__('auth_ui.login.heading')" :description="__('auth_ui.login.description')">
        <Head :title="__('auth_ui.login.title')" />

        <!-- Status message -->
        <div
            v-if="status"
            class="mb-4 flex items-center gap-2 rounded-lg border border-primary/20 bg-primary/10 px-4 py-2.5 text-sm font-medium text-primary"
        >
            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-primary" />
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="flex flex-col gap-5">
            <div class="grid gap-5">
                <!-- Username field -->
                <div class="grid gap-2">
                    <Label for="username" class="text-sm font-semibold text-foreground">
                        {{ __('auth_ui.login.label_username') }}
                    </Label>
                    <Input
                        id="username"
                        type="text"
                        required
                        autofocus
                        :tabindex="1"
                        autocomplete="username"
                        v-model="form.username"
                        :placeholder="__('auth_ui.login.placeholder_username')"
                        class="h-11 rounded-xl border-border/70 bg-background/80 transition-colors duration-200 focus-visible:border-primary focus-visible:ring-primary/30"
                    />
                    <InputError :message="form.errors.username" />
                </div>

                <!-- Password field -->
                <div class="grid gap-2">
                    <div class="flex items-center justify-between">
                        <Label for="password" class="text-sm font-semibold text-foreground">
                            {{ __('auth_ui.login.label_password') }}
                        </Label>
                        <TextLink
                            v-if="canResetPassword"
                            :href="route('password.request')"
                            class="text-xs font-medium text-primary hover:text-primary/80"
                            :tabindex="5"
                        >
                            {{ __('auth_ui.login.forgot_password') }}
                        </TextLink>
                    </div>
                    <Input
                        id="password"
                        type="password"
                        required
                        :tabindex="2"
                        autocomplete="current-password"
                        v-model="form.password"
                        :placeholder="__('auth_ui.login.placeholder_password')"
                        class="h-11 rounded-xl border-border/70 bg-background/80 transition-colors duration-200 focus-visible:border-primary focus-visible:ring-primary/30"
                    />
                    <InputError :message="form.errors.password" />
                </div>

                <!-- Remember me -->
                <div class="flex items-center gap-2.5">
                    <Checkbox id="remember" v-model="form.remember" :tabindex="3" />
                    <Label for="remember" class="cursor-pointer text-sm text-muted-foreground select-none">
                        {{ __('auth_ui.login.remember_me') }}
                    </Label>
                </div>

                <!-- Submit button -->
                <Button
                    type="submit"
                    :tabindex="4"
                    :disabled="form.processing"
                    class="login-btn mt-1 h-11 w-full rounded-xl border-0 font-semibold text-white transition-all duration-200 disabled:opacity-60"
                >
                    <LoaderCircle v-if="form.processing" class="mr-2 h-4 w-4 animate-spin" />
                    {{ __('auth_ui.login.button_login') }}
                </Button>
            </div>

            <!-- Divider -->
            <div class="relative my-1">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-border/50" />
                </div>
            </div>

            <!-- Sign up link -->
            <div class="text-center text-sm text-muted-foreground">
                {{ __('auth_ui.login.no_account') }}
                <TextLink :href="route('register')" :tabindex="5" class="font-semibold text-primary hover:text-primary/80">
                    {{ __('auth_ui.login.sign_up') }}
                </TextLink>
            </div>
        </form>
    </AuthBase>
</template>

<style scoped>
.login-btn {
    background: linear-gradient(135deg, hsl(162 72% 27%), hsl(176 60% 38%));
    box-shadow:
        0 4px 16px hsl(162 72% 27% / 0.35),
        0 1px 3px hsl(162 72% 27% / 0.2);
}
.login-btn:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow:
        0 6px 22px hsl(162 72% 27% / 0.45),
        0 2px 6px hsl(162 72% 27% / 0.25);
    filter: brightness(1.06);
}
.login-btn:active:not(:disabled) {
    transform: translateY(0);
}
</style>
