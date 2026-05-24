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
import { Eye, Plus, QrCode, Search, Trash2 } from 'lucide-vue-next';
import { ref, watch } from 'vue';

interface Attendance {
    id: number;
    schedule_id: number;
    schedule_snapshot: any;
    date: string;
}

interface PaginatedAttendances {
    data: Attendance[];
    meta: PaginationMeta;
}

const props = defineProps<{
    attendances: PaginatedAttendances;
    can?: { create?: boolean; delete?: boolean; detail?: boolean; scan?: boolean };
}>();

const { __ } = useTrans();
const search = ref('');

watch(search, (value) => {
    router.get(
        route('attendance.index'),
        { search: value },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['attendances'],
        },
    );
});

function deleteAttendance(id: number) {
    if (confirm(__('attendance.delete_confirm'))) {
        router.delete(route('attendance.destroy', id), {
            preserveScroll: true,
        });
    }
}
</script>

<template>
    <AppLayout :title="__('attendance.title')">
        <div class="space-y-6 p-6">
            <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
                <div>
                    <h1 class="text-center text-2xl font-semibold md:text-left">{{ __('attendance.title') }}</h1>
                    <p class="md-text:left text-center text-sm text-muted-foreground">{{ __('attendance.subtitle') }}</p>
                </div>
                <Button v-if="props.can?.create" as-child>
                    <Link :href="route('attendance.create')">
                        <Plus class="mr-2 h-4 w-4" />
                        {{ __('attendance.button_create') }}
                    </Link>
                </Button>
            </div>

            <Card>
                <CardHeader>
                    <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
                        <CardTitle>{{ __('attendance.all_attendances') }}</CardTitle>
                        <div class="relative w-full md:w-64">
                            <Search class="absolute top-2.5 left-2 h-4 w-4 text-muted-foreground" />
                            <Input v-model="search" type="search" :placeholder="__('attendance.search_placeholder')" class="pl-8" />
                        </div>
                    </div>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>{{ __('attendance.label_schedule') }}</TableHead>
                                <TableHead>{{ __('attendance.label_date') }}</TableHead>
                                <TableHead>{{ __('attendance.label_clock_in') }}</TableHead>
                                <TableHead>{{ __('attendance.label_clock_out') }}</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-if="attendances.data.length === 0">
                                <TableCell colspan="5" class="p-0">
                                    <Empty class="rounded-none border-none">
                                        <EmptyContent>
                                            <EmptyMedia variant="icon">
                                                <Search class="size-6 text-muted-foreground" />
                                            </EmptyMedia>
                                            <EmptyHeader>
                                                <EmptyTitle>{{ __('attendance.no_data') }}</EmptyTitle>
                                                <EmptyDescription>
                                                    {{ __('common.no_data_description') }}
                                                </EmptyDescription>
                                            </EmptyHeader>
                                        </EmptyContent>
                                    </Empty>
                                </TableCell>
                            </TableRow>
                            <TableRow v-for="attendance in attendances.data" :key="attendance.id">
                                <TableCell class="font-medium">{{ attendance.schedule_snapshot.name }}</TableCell>
                                <TableCell>{{ attendance.date }}</TableCell>
                                <TableCell>{{ attendance.schedule_snapshot.clock_in }}</TableCell>
                                <TableCell>{{ attendance.schedule_snapshot.clock_out }}</TableCell>
                                <TableCell class="text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <Button v-if="props.can?.scan" variant="ghost" size="sm" as-child>
                                            <Link :href="route('attendance.scan', attendance.id)">
                                                <QrCode class="h-4 w-4" />
                                            </Link>
                                        </Button>
                                        <Button v-if="props.can?.detail" variant="ghost" size="sm" as-child>
                                            <Link :href="route('attendance.show', attendance.id)">
                                                <Eye class="h-4 w-4" />
                                            </Link>
                                        </Button>
                                        <Button v-if="props.can?.delete" variant="destructive" size="sm" @click="deleteAttendance(attendance.id)">
                                            <Trash2 class="h-4 w-4" />
                                        </Button>
                                    </div>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>

                    <DataPagination :meta="attendances.meta" route-name="attendance.index" />
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
