<script setup lang="ts">
import InputError from '@/components/custom-ui/typography/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useTrans } from '@/composables/useTrans';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';

interface User {
    id: number;
    name: string;
    marriage_data?: {
        status?: 'ready_to_marry' | 'not_ready' | 'open_to_guidance' | '' | null;
        candidate_criteria?: string | null;
        target_marriage_age?: number | null;
    } | null;
}

const props = defineProps<{ user: User }>();

const { __ } = useTrans();
const m = props.user.marriage_data || {};

const form = useForm({
    status: (m.status as any) || '',
    candidate_criteria: m.candidate_criteria || '',
    target_marriage_age: m.target_marriage_age ?? '',
});

function submit() {
    form.post(route('master-data.users.data.marriage.upsert', props.user.id), { preserveScroll: true });
}
</script>

<template>
    <AppLayout :title="__('user_marriage.title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('master-data.users.data', user.id)">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">{{ __('user_marriage.title') }}</h1>
                    <p class="text-sm text-muted-foreground">{{ __('user_marriage.subtitle', { name: user.name }) }}</p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>{{ __('user_marriage.information_card') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="status">{{ __('user_marriage.label_status') }}</Label>
                                <select
                                    id="status"
                                    v-model="form.status"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs"
                                    :aria-invalid="!!form.errors.status"
                                >
                                    <option value="">{{ __('user_marriage.placeholder_status') }}</option>
                                    <option value="ready_to_marry">{{ __('user_marriage.status_ready') }}</option>
                                    <option value="not_ready">{{ __('user_marriage.status_not_ready') }}</option>
                                    <option value="open_to_guidance">{{ __('user_marriage.status_open') }}</option>
                                </select>
                                <InputError :message="form.errors.status" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="target_marriage_age">{{ __('user_marriage.label_target_age') }}</Label>
                                <Input
                                    id="target_marriage_age"
                                    v-model.number="form.target_marriage_age"
                                    type="number"
                                    min="15"
                                    max="80"
                                    :aria-invalid="!!form.errors.target_marriage_age"
                                />
                                <InputError :message="form.errors.target_marriage_age" />
                            </div>

                            <div class="grid gap-2 md:col-span-2">
                                <Label for="candidate_criteria">{{ __('user_marriage.label_criteria') }}</Label>
                                <textarea
                                    id="candidate_criteria"
                                    v-model="form.candidate_criteria"
                                    rows="3"
                                    class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs transition-all placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none"
                                    :placeholder="__('user_marriage.placeholder_criteria')"
                                    :aria-invalid="!!form.errors.candidate_criteria"
                                ></textarea>
                                <InputError :message="form.errors.candidate_criteria" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <Button type="submit" :disabled="form.processing"> {{ __('user_marriage.button_save') }} </Button>
                            <Button variant="outline" type="button" as-child>
                                <Link :href="route('master-data.users.data', user.id)">{{ __('user_marriage.button_cancel') }}</Link>
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
