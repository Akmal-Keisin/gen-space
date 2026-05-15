<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { useTrans } from '@/composables/useTrans';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, Edit } from 'lucide-vue-next';

interface Template {
    id: number;
    name: string;
    clock_in: string;
    clock_out: string;
    manageable_type: string | null;
    manageable: {
        name: string;
    } | null;
}

interface Props {
    template: {
        data: Template;
    };
    can: {
        edit: boolean;
    };
}

const props = defineProps<Props>();
const { __ } = useTrans();
</script>

<template>
    <AppLayout title="Schedule Template Details">
        <div class="space-y-6 p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="outline" size="icon" as-child>
                        <Link :href="route('schedule.templates.index')">
                            <ArrowLeft class="h-4 w-4" />
                        </Link>
                    </Button>
                    <div>
                        <h1 class="text-2xl font-semibold">{{ template.data.name }}</h1>
                        <p class="text-sm text-muted-foreground">Detailed view of the schedule template.</p>
                    </div>
                </div>
                <Button v-if="can.edit" as-child>
                    <Link :href="route('schedule.templates.edit', template.data.id)">
                        <Edit class="mr-2 h-4 w-4" />
                        Edit Template
                    </Link>
                </Button>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>Time Settings</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Clock In</p>
                                <p class="text-lg font-semibold">{{ template.data.clock_in }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-muted-foreground">Clock Out</p>
                                <p class="text-lg font-semibold">{{ template.data.clock_out }}</p>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Scope Information</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Scope Type</p>
                            <p class="text-lg font-semibold capitalize">{{ template.data.manageable_type || 'Global' }}</p>
                        </div>
                        <div v-if="template.data.manageable">
                            <p class="text-sm font-medium text-muted-foreground">Assigned to</p>
                            <p class="text-lg font-semibold">{{ template.data.manageable.name }}</p>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
