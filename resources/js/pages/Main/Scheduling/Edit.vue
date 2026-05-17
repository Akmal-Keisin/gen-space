<script setup lang="ts">
import InputError from '@/components/custom-ui/typography/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Checkbox } from '@/components/ui/checkbox';
import AppLayout from '@/layouts/AppLayout.vue';
import { useTrans } from '@/composables/useTrans';
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';

interface UserCategoryOption {
    label: string;
    value: string;
}

interface ScheduleData {
    id: number;
    name: string;
    date: string;
    open_gate_at: string;
    clock_in: string;
    clock_out: string;
    user_categories: string[];
}

const props = defineProps<{
    schedule: { data: ScheduleData };
    userCategories: UserCategoryOption[];
}>();

const { __ } = useTrans();

const form = useForm({
    name: props.schedule.data.name,
    date: props.schedule.data.date,
    open_gate_at: props.schedule.data.open_gate_at,
    clock_in: props.schedule.data.clock_in,
    clock_out: props.schedule.data.clock_out,
    user_categories: props.schedule.data.user_categories,
});

function submit() {
    form.put(route('scheduling.update', props.schedule.data.id), {
        preserveScroll: true,
    });
}

function toggleCategory(value: string) {
    const index = form.user_categories.indexOf(value);
    if (index > -1) {
        form.user_categories.splice(index, 1);
    } else {
        form.user_categories.push(value);
    }
}
</script>

<template>
    <AppLayout :title="__('scheduling.edit_title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('scheduling.index')">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">{{ __('scheduling.edit_title') }}</h1>
                    <p class="text-sm text-muted-foreground">{{ __('scheduling.edit_subtitle') }}</p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>{{ __('scheduling.information_card') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-6 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="name">{{ __('scheduling.label_name') }}</Label>
                                <Input id="name" v-model="form.name" type="text" :placeholder="__('scheduling.placeholder_name')" :aria-invalid="!!form.errors.name" />
                                <InputError :message="form.errors.name" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="date">{{ __('scheduling.label_date') }}</Label>
                                <Input id="date" v-model="form.date" type="date" :aria-invalid="!!form.errors.date" />
                                <InputError :message="form.errors.date" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="open_gate_at">{{ __('scheduling.label_open_gate_at') }}</Label>
                                <Input id="open_gate_at" v-model="form.open_gate_at" type="time" :aria-invalid="!!form.errors.open_gate_at" />
                                <InputError :message="form.errors.open_gate_at" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="clock_in">{{ __('scheduling.label_clock_in') }}</Label>
                                <Input id="clock_in" v-model="form.clock_in" type="time" :aria-invalid="!!form.errors.clock_in" />
                                <InputError :message="form.errors.clock_in" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="clock_out">{{ __('scheduling.label_clock_out') }}</Label>
                                <Input id="clock_out" v-model="form.clock_out" type="time" :aria-invalid="!!form.errors.clock_out" />
                                <InputError :message="form.errors.clock_out" />
                            </div>
                        </div>

                        <div class="grid gap-2">
                            <Label>{{ __('scheduling.label_user_categories') }}</Label>
                            <div class="grid grid-cols-2 gap-4 md:grid-cols-3">
                                <div v-for="category in props.userCategories" :key="category.value" class="flex items-center space-x-2">
                                    <Checkbox
                                        :id="category.value"
                                        :checked="form.user_categories.includes(category.value)"
                                        @update:checked="toggleCategory(category.value)"
                                    />
                                    <Label :for="category.value" class="text-sm font-normal cursor-pointer">
                                        {{ category.label }}
                                    </Label>
                                </div>
                            </div>
                            <InputError :message="form.errors.user_categories" />
                        </div>

                        <div class="flex items-center gap-4">
                            <Button type="submit" :disabled="form.processing">{{ __('scheduling.button_update') }}</Button>
                            <Button variant="outline" type="button" as-child>
                                <Link :href="route('scheduling.index')">{{ __('scheduling.button_cancel') }}</Link>
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
