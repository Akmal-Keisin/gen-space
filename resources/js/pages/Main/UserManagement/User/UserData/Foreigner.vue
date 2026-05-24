<script setup lang="ts">
import InputError from '@/components/custom-ui/typography/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';

interface User {
    id: number;
    name: string;
    foreigner_data?: {
        province?: string | null;
        regency?: string | null;
        region?: string | null;
        village?: string | null;
        group?: string | null;
    } | null;
}

const props = defineProps<{
    user: User;
}>();

const form = useForm({
    province: props.user.foreigner_data?.province ?? '',
    regency: props.user.foreigner_data?.regency ?? '',
    region: props.user.foreigner_data?.region ?? '',
    village: props.user.foreigner_data?.village ?? '',
    group: props.user.foreigner_data?.group ?? '',
});

function submit() {
    form.post(route('master-data.users.data.foreigner.upsert', props.user.id), { preserveScroll: true });
}
</script>

<template>
    <AppLayout :title="__('user_foreigner.title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('master-data.users.data', user.id)">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">{{ __('user_foreigner.title') }}</h1>
                    <p class="text-sm text-muted-foreground">{{ __('user_foreigner.subtitle', { name: user.name }) }}</p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>{{ __('user_foreigner.information_card') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="province">{{ __('user_foreigner.label_province') }}</Label>
                                <Input
                                    id="province"
                                    v-model="form.province"
                                    type="text"
                                    :placeholder="__('user_foreigner.placeholder_province')"
                                    :aria-invalid="!!form.errors.province"
                                />
                                <InputError :message="form.errors.province" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="regency">{{ __('user_foreigner.label_regency') }}</Label>
                                <Input
                                    id="regency"
                                    v-model="form.regency"
                                    type="text"
                                    :placeholder="__('user_foreigner.placeholder_regency')"
                                    :aria-invalid="!!form.errors.regency"
                                />
                                <InputError :message="form.errors.regency" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="region">{{ __('user_foreigner.label_region') }}</Label>
                                <Input
                                    id="region"
                                    v-model="form.region"
                                    type="text"
                                    :placeholder="__('user_foreigner.placeholder_region')"
                                    :aria-invalid="!!form.errors.region"
                                />
                                <InputError :message="form.errors.region" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="village">{{ __('user_foreigner.label_village') }}</Label>
                                <Input
                                    id="village"
                                    v-model="form.village"
                                    type="text"
                                    :placeholder="__('user_foreigner.placeholder_village')"
                                    :aria-invalid="!!form.errors.village"
                                />
                                <InputError :message="form.errors.village" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="group">{{ __('user_foreigner.label_group') }}</Label>
                                <Input
                                    id="group"
                                    v-model="form.group"
                                    type="text"
                                    :placeholder="__('user_foreigner.placeholder_group')"
                                    :aria-invalid="!!form.errors.group"
                                />
                                <InputError :message="form.errors.group" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <Button type="submit" :disabled="form.processing"> {{ __('user_foreigner.button_save') }} </Button>
                            <Button variant="outline" type="button" as-child>
                                <Link :href="route('master-data.users.data', user.id)">{{ __('user_foreigner.button_cancel') }}</Link>
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
