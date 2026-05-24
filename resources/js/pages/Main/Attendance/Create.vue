<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { useTrans } from '@/composables/useTrans';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save } from 'lucide-vue-next';

const props = defineProps<{
    schedules: Array<{ id: number; name: string; date: string; clock_in: string; clock_out: string }>;
}>();

const { __ } = useTrans();

const form = useForm({
    schedule_id: '',
});

function submit() {
    form.post(route('attendance.store'));
}
</script>

<template>
    <AppLayout :title="__('attendance.create_title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('attendance.index')">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">{{ __('attendance.create_title') }}</h1>
                    <p class="text-sm text-muted-foreground">{{ __('attendance.create_subtitle') }}</p>
                </div>
            </div>

            <Card class="max-w-2xl">
                <CardHeader>
                    <CardTitle>{{ __('attendance.information_card') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="space-y-2">
                            <Label for="schedule">{{ __('attendance.label_schedule') }}</Label>
                            <Select v-model="form.schedule_id">
                                <SelectTrigger :class="{ 'ring-2 ring-destructive': form.errors.schedule_id }">
                                    <SelectValue :placeholder="__('attendance.placeholder_schedule')" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="schedule in props.schedules" :key="schedule.id" :value="String(schedule.id)">
                                        {{ schedule.name }} ({{ schedule.date }})
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <p v-if="form.errors.schedule_id" class="text-sm text-destructive">{{ form.errors.schedule_id }}</p>
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <Button variant="outline" type="button" as-child>
                                <Link :href="route('attendance.index')">{{ __('attendance.button_cancel') }}</Link>
                            </Button>
                            <Button type="submit" :disabled="form.processing">
                                <Save class="mr-2 h-4 w-4" />
                                {{ __('attendance.button_store') }}
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
