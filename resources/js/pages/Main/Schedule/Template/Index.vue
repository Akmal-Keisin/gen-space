<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Empty, EmptyContent, EmptyDescription, EmptyHeader, EmptyMedia, EmptyTitle } from '@/components/ui/empty';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { useTrans } from '@/composables/useTrans';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { Edit, Plus, Search, Trash } from 'lucide-vue-next';
import { ref, watch } from 'vue';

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
    templates: {
        data: Template[];
        meta: any;
        links: any;
    };
    can: {
        create: boolean;
        edit: boolean;
        delete: boolean;
        detail: boolean;
    };
}

defineProps<Props>();
const { __ } = useTrans();
const search = ref(new URLSearchParams(window.location.search).get('search') || '');

watch(search, (value) => {
    router.get(
        route('schedule.templates.index'),
        { search: value },
        { preserveState: true, replace: true }
    );
});

function deleteTemplate(id: number) {
    if (confirm('Are you sure you want to delete this template?')) {
        router.delete(route('schedule.templates.destroy', id));
    }
}
</script>

<template>
    <AppLayout :title="__('schedule.title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">{{ __('schedule.title') }}</h1>
                    <p class="text-sm text-muted-foreground">{{ __('schedule.subtitle') }}</p>
                </div>
                <Button v-if="can.create" as-child>
                    <Link :href="route('schedule.templates.create')">
                        <Plus class="mr-2 h-4 w-4" />
                        {{ __('schedule.button_create') }}
                    </Link>
                </Button>
            </div>

            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <CardTitle>{{ __('schedule.all_templates') }}</CardTitle>
                        <div class="relative w-72">
                            <Search class="absolute left-2.5 top-2.5 h-4 w-4 text-muted-foreground" />
                            <Input v-model="search" type="search" :placeholder="__('schedule.search_placeholder')" class="pl-8" />
                        </div>
                    </div>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Name</TableHead>
                                <TableHead>Clock In</TableHead>
                                <TableHead>Clock Out</TableHead>
                                <TableHead>Scope</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-if="templates.data.length === 0">
                                <TableCell colspan="5" class="p-0">
                                    <Empty class="rounded-none border-none">
                                        <EmptyContent>
                                            <EmptyMedia variant="icon">
                                                <Search class="size-6 text-muted-foreground" />
                                            </EmptyMedia>
                                            <EmptyHeader>
                                                <EmptyTitle>{{ __('schedule.no_data') }}</EmptyTitle>
                                                <EmptyDescription>
                                                    {{ __('common.no_data_description') }}
                                                </EmptyDescription>
                                            </EmptyHeader>
                                        </EmptyContent>
                                    </Empty>
                                </TableCell>
                            </TableRow>
                            <TableRow v-for="template in templates.data" :key="template.id">
                                <TableCell class="font-medium">{{ template.name }}</TableCell>
                                <TableCell>{{ template.clock_in }}</TableCell>
                                <TableCell>{{ template.clock_out }}</TableCell>
                                <TableCell>
                                    <span v-if="template.manageable" class="capitalize">
                                        {{ template.manageable_type }}: {{ template.manageable.name }}
                                    </span>
                                    <span v-else class="text-muted-foreground italic">Global</span>
                                </TableCell>
                                <TableCell class="text-right">
                                    <div class="flex justify-end gap-2">
                                        <Button v-if="can.edit" variant="ghost" size="icon" as-child>
                                            <Link :href="route('schedule.templates.edit', template.id)">
                                                <Edit class="h-4 w-4" />
                                            </Link>
                                        </Button>
                                        <Button v-if="can.delete" variant="ghost" size="icon" @click="deleteTemplate(template.id)">
                                            <Trash class="h-4 w-4 text-destructive" />
                                        </Button>
                                    </div>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
