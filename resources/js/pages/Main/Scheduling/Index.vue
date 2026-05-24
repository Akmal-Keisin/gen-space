<script setup lang="ts">
import DataPagination, { PaginationMeta } from '@/components/shared/DataPagination.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Empty, EmptyContent, EmptyDescription, EmptyHeader, EmptyMedia, EmptyTitle } from '@/components/ui/empty';
import { Input } from '@/components/ui/input';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { useTrans } from '@/composables/useTrans';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { Calendar, Eye, List, Pencil, Plus, Search, Trash2 } from 'lucide-vue-next';
import { ref, watch } from 'vue';
import CalendarView from './CalendarView.vue';

interface Schedule {
    id: number;
    name: string;
    date: string;
    clock_in: string;
    clock_out: string;
}

interface PaginatedSchedules {
    data: Schedule[];
    meta: PaginationMeta;
}

const props = defineProps<{
    schedules: PaginatedSchedules;
    can?: { create?: boolean; edit?: boolean; delete?: boolean; detail?: boolean };
}>();

const { __ } = useTrans();
const search = ref('');
const viewMode = ref<'list' | 'calendar'>('list');

watch(search, (value) => {
    router.get(
        route('scheduling.index'),
        { search: value },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['schedules'],
        },
    );
});

function deleteSchedule(id: number) {
    if (confirm(__('scheduling.delete_confirm'))) {
        router.delete(route('scheduling.destroy', id), {
            preserveScroll: true,
        });
    }
}
</script>

<template>
    <AppLayout :title="__('scheduling.title')">
        <div class="space-y-6 p-6">
            <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
                <div>
                    <h1 class="text-center text-2xl font-semibold md:text-left">{{ __('scheduling.title') }}</h1>
                    <p class="md-text:left text-center text-sm text-muted-foreground">{{ __('scheduling.subtitle') }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex items-center rounded-md border bg-muted/40 p-1">
                        <Button
                            variant="ghost"
                            size="sm"
                            :class="[viewMode === 'list' ? 'bg-background shadow-sm' : 'hover:bg-background/50']"
                            @click="viewMode = 'list'"
                        >
                            <List class="mr-2 h-4 w-4" />
                            {{ __('List') }}
                        </Button>
                        <Button
                            variant="ghost"
                            size="sm"
                            :class="[viewMode === 'calendar' ? 'bg-background shadow-sm' : 'hover:bg-background/50']"
                            @click="viewMode = 'calendar'"
                        >
                            <Calendar class="mr-2 h-4 w-4" />
                            {{ __('Calendar') }}
                        </Button>
                    </div>
                    <Button v-if="props.can?.create" as-child>
                        <Link :href="route('scheduling.create')">
                            <Plus class="mr-2 h-4 w-4" />
                            {{ __('scheduling.button_create') }}
                        </Link>
                    </Button>
                </div>
            </div>

            <template v-if="viewMode === 'list'">
                <Card>
                    <CardHeader>
                        <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
                            <CardTitle>{{ __('scheduling.all_schedules') }}</CardTitle>
                            <div class="relative w-full md:w-64">
                                <Search class="absolute top-2.5 left-2 h-4 w-4 text-muted-foreground" />
                                <Input v-model="search" type="search" :placeholder="__('scheduling.search_placeholder')" class="pl-8" />
                            </div>
                        </div>
                    </CardHeader>
                    <CardContent>
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>{{ __('scheduling.label_name') }}</TableHead>
                                    <TableHead>{{ __('scheduling.label_date') }}</TableHead>
                                    <TableHead>{{ __('scheduling.label_clock_in') }}</TableHead>
                                    <TableHead>{{ __('scheduling.label_clock_out') }}</TableHead>
                                    <TableHead class="text-right">Actions</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow v-if="schedules.data.length === 0">
                                    <TableCell colspan="5" class="p-0">
                                        <Empty class="rounded-none border-none">
                                            <EmptyContent>
                                                <EmptyMedia variant="icon">
                                                    <Search class="size-6 text-muted-foreground" />
                                                </EmptyMedia>
                                                <EmptyHeader>
                                                    <EmptyTitle>{{ __('scheduling.no_data') }}</EmptyTitle>
                                                    <EmptyDescription>
                                                        {{ __('common.no_data_description') }}
                                                    </EmptyDescription>
                                                </EmptyHeader>
                                            </EmptyContent>
                                        </Empty>
                                    </TableCell>
                                </TableRow>
                                <TableRow v-for="schedule in schedules.data" :key="schedule.id">
                                    <TableCell class="font-medium">{{ schedule.name }}</TableCell>
                                    <TableCell>{{ schedule.date }}</TableCell>
                                    <TableCell>{{ schedule.clock_in }}</TableCell>
                                    <TableCell>{{ schedule.clock_out }}</TableCell>
                                    <TableCell class="text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <Button v-if="props.can?.detail" variant="ghost" size="sm" as-child>
                                                <Link :href="route('scheduling.show', schedule.id)">
                                                    <Eye class="h-4 w-4" />
                                                </Link>
                                            </Button>
                                            <Button v-if="props.can?.edit" variant="outline" size="sm" as-child>
                                                <Link :href="route('scheduling.edit', schedule.id)">
                                                    <Pencil class="h-4 w-4" />
                                                </Link>
                                            </Button>
                                            <Button v-if="props.can?.delete" variant="destructive" size="sm" @click="deleteSchedule(schedule.id)">
                                                <Trash2 class="h-4 w-4" />
                                            </Button>
                                        </div>
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>

                        <DataPagination :meta="schedules.meta" route-name="scheduling.index" />
                    </CardContent>
                </Card>
            </template>
            <template v-else>
                <CalendarView />
            </template>
        </div>
    </AppLayout>
</template>
