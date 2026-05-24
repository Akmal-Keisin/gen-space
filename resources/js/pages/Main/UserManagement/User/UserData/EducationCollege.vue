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
    education_college?: {
        name?: string | null;
        faculty?: string | null;
        study_program?: string | null;
        year_entered?: number | null;
        semester?: number | null;
        status?: 'enrolled' | 'leave' | 'graduated' | 'dropped' | '' | null;
    } | null;
}

const props = defineProps<{ user: User }>();

const { __ } = useTrans();
const ed = props.user.education_college || {};

const form = useForm({
    name: ed.name || '',
    faculty: ed.faculty || '',
    study_program: ed.study_program || '',
    year_entered: ed.year_entered ?? '',
    semester: ed.semester ?? '',
    status: (ed.status as any) || '',
});

function submit() {
    form.post(route('master-data.users.data.education-college.upsert', props.user.id), { preserveScroll: true });
}
</script>

<template>
    <AppLayout :title="__('user_education.college.title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('master-data.users.data', user.id)">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">{{ __('user_education.college.title') }}</h1>
                    <p class="text-sm text-muted-foreground">{{ __('user_education.college.subtitle', { name: user.name }) }}</p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>{{ __('user_education.college.information_card') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="name">{{ __('user_education.college.label_name') }}</Label>
                                <Input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    :placeholder="__('user_education.college.placeholder_name')"
                                    :aria-invalid="!!form.errors.name"
                                />
                                <InputError :message="form.errors.name" />
                            </div>
                            <div class="grid gap-2">
                                <Label for="faculty">{{ __('user_education.college.label_faculty') }}</Label>
                                <Input
                                    id="faculty"
                                    v-model="form.faculty"
                                    type="text"
                                    :placeholder="__('user_education.college.placeholder_faculty')"
                                    :aria-invalid="!!form.errors.faculty"
                                />
                                <InputError :message="form.errors.faculty" />
                            </div>
                            <div class="grid gap-2">
                                <Label for="study_program">{{ __('user_education.college.label_major') }}</Label>
                                <Input
                                    id="study_program"
                                    v-model="form.study_program"
                                    type="text"
                                    :placeholder="__('user_education.college.placeholder_major')"
                                    :aria-invalid="!!form.errors.study_program"
                                />
                                <InputError :message="form.errors.study_program" />
                            </div>
                            <div class="grid gap-2">
                                <Label for="year_entered">{{ __('user_education.college.label_year') }}</Label>
                                <Input
                                    id="year_entered"
                                    v-model.number="form.year_entered"
                                    type="number"
                                    min="1950"
                                    :max="new Date().getFullYear() + 1"
                                    :placeholder="__('user_education.college.placeholder_year')"
                                    :aria-invalid="!!form.errors.year_entered"
                                />
                                <InputError :message="form.errors.year_entered" />
                            </div>
                            <div class="grid gap-2">
                                <Label for="semester">{{ __('user_education.college.label_semester') }}</Label>
                                <Input
                                    id="semester"
                                    v-model.number="form.semester"
                                    type="number"
                                    min="1"
                                    :placeholder="__('user_education.college.placeholder_semester')"
                                    :aria-invalid="!!form.errors.semester"
                                />
                                <InputError :message="form.errors.semester" />
                            </div>
                            <div class="grid gap-2">
                                <Label for="status">{{ __('user_education.college.label_status') }}</Label>
                                <select
                                    id="status"
                                    v-model="form.status"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs"
                                    :aria-invalid="!!form.errors.status"
                                >
                                    <option value="">{{ __('user_education.college.placeholder_status') }}</option>
                                    <option value="enrolled">{{ __('user_education.college.status_enrolled') }}</option>
                                    <option value="leave">{{ __('user_education.college.status_leave') }}</option>
                                    <option value="graduated">{{ __('user_education.college.status_graduated') }}</option>
                                    <option value="dropped">{{ __('user_education.college.status_dropped') }}</option>
                                </select>
                                <InputError :message="form.errors.status" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <Button type="submit" :disabled="form.processing"> {{ __('user_education.college.button_save') }} </Button>
                            <Button variant="outline" type="button" as-child>
                                <Link :href="route('master-data.users.data', user.id)">{{ __('user_education.button_cancel') }}</Link>
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
