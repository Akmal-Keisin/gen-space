<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { useTrans } from '@/composables/useTrans';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, Pencil } from 'lucide-vue-next';

interface ScheduleData {
    id: number;
    name: string;
    date: string;
    open_gate_at: string;
    clock_in: string;
    clock_out: string;
    user_categories: string[];
    manageable_type: string | null;
    manageable_id: number | null;
    manageable: { name: string } | null;
}

const props = defineProps<{
    schedule: { data: ScheduleData };
    can?: { edit?: boolean };
}>();

const { __ } = useTrans();

const getScopeLabel = (type: string | null) => {
    switch (type) {
        case 'region': return 'Region';
        case 'village': return 'Village';
        case 'group': return 'Group';
        default: return 'Global';
    }
};
</script>

<template>
    <AppLayout :title="__('scheduling.detail_title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <Button variant="outline" size="icon" as-child>
                        <Link :href="route('scheduling.index')">
                            <ArrowLeft class="h-4 w-4" />
                        </Link>
                    </Button>
                    <div>
                        <h1 class="text-2xl font-semibold">{{ __('scheduling.detail_title') }}</h1>
                        <p class="text-sm text-muted-foreground">{{ props.schedule.data.name }}</p>
                    </div>
                </div>
                <Button v-if="props.can?.edit" variant="outline" as-child>
                    <Link :href="route('scheduling.edit', props.schedule.data.id)">
                        <Pencil class="mr-2 h-4 w-4" />
                        Edit
                    </Link>
                </Button>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>{{ __('scheduling.information_card') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="grid gap-6 md:grid-cols-2">
                        <div class="grid gap-1">
                            <Label class="text-muted-foreground">{{ __('scheduling.label_name') }}</Label>
                            <p class="text-lg font-medium">{{ props.schedule.data.name }}</p>
                        </div>

                        <div class="grid gap-1">
                            <Label class="text-muted-foreground">{{ __('scheduling.label_date') }}</Label>
                            <p class="text-lg font-medium">{{ props.schedule.data.date }}</p>
                        </div>

                        <div class="grid gap-1">
                            <Label class="text-muted-foreground">{{ __('scheduling.label_open_gate_at') }}</Label>
                            <p class="text-lg font-medium">{{ props.schedule.data.open_gate_at }}</p>
                        </div>

                        <div class="grid gap-1">
                            <Label class="text-muted-foreground">{{ __('scheduling.label_clock_in') }}</Label>
                            <p class="text-lg font-medium">{{ props.schedule.data.clock_in }}</p>
                        </div>

                        <div class="grid gap-1">
                            <Label class="text-muted-foreground">{{ __('scheduling.label_clock_out') }}</Label>
                            <p class="text-lg font-medium">{{ props.schedule.data.clock_out }}</p>
                        </div>

                        <div class="grid gap-1">
                            <Label class="text-muted-foreground">Scope</Label>
                            <p class="text-lg font-medium">
                                {{ getScopeLabel(props.schedule.data.manageable_type) }}
                                <span v-if="props.schedule.data.manageable">
                                    : {{ props.schedule.data.manageable.name }}
                                </span>
                            </p>
                        </div>

                        <div class="grid gap-1 md:col-span-2">
                            <Label class="text-muted-foreground">{{ __('scheduling.label_user_categories') }}</Label>
                            <div class="flex flex-wrap gap-2">
                                <span
                                    v-for="category in props.schedule.data.user_categories"
                                    :key="category"
                                    class="inline-flex items-center rounded-full bg-primary/10 px-2.5 py-0.5 text-xs font-medium text-primary"
                                >
                                    {{ category }}
                                </span>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
