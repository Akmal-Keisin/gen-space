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
import { Pencil, Plus, Search, Trash2 } from 'lucide-vue-next';
import { ref, watch } from 'vue';

interface Region {
    id: number;
    name: string;
}

interface Village {
    id: number;
    name: string;
    region?: Region;
}

interface PaginatedVillages {
    data: Village[];
    meta: PaginationMeta;
}

const props = defineProps<{
    villages: PaginatedVillages;
    can?: { create?: boolean; edit?: boolean; delete?: boolean };
}>();

const { __ } = useTrans();
const search = ref('');

watch(search, (value) => {
    router.get(
        route('master-data.village.index'),
        { search: value },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['villages'],
        },
    );
});

function deleteVillage(id: number) {
    if (confirm(__('village.delete_confirm'))) {
        router.delete(route('master-data.village.destroy', id), {
            preserveScroll: true,
        });
    }
}
</script>

<template>
    <AppLayout :title="__('village.title')">
        <div class="space-y-6 p-6">
            <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
                <div>
                    <h1 class="text-center text-2xl font-semibold md:text-left">{{ __('village.title') }}</h1>
                    <p class="md-text:left text-center text-sm text-muted-foreground">{{ __('village.subtitle') }}</p>
                </div>
                <Button v-if="props.can?.create" as-child>
                    <Link :href="route('master-data.village.create')">
                        <Plus class="mr-2 h-4 w-4" />
                        {{ __('village.button_create') }}
                    </Link>
                </Button>
            </div>

            <Card>
                <CardHeader>
                    <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
                        <CardTitle>{{ __('village.all_villages') }}</CardTitle>
                        <div>
                            <Input v-model="search" type="search" :placeholder="__('village.search_placeholder')" />
                        </div>
                    </div>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>{{ __('village.label_region') }}</TableHead>
                                <TableHead>{{ __('village.label_name') }}</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-if="villages.data.length === 0">
                                <TableCell colspan="3" class="p-0">
                                    <Empty class="rounded-none border-none">
                                        <EmptyContent>
                                            <EmptyMedia variant="icon">
                                                <Search class="size-6 text-muted-foreground" />
                                            </EmptyMedia>
                                            <EmptyHeader>
                                                <EmptyTitle>{{ __('village.no_data') }}</EmptyTitle>
                                                <EmptyDescription>
                                                    {{ __('common.no_data_description') }}
                                                </EmptyDescription>
                                            </EmptyHeader>
                                        </EmptyContent>
                                    </Empty>
                                </TableCell>
                            </TableRow>
                            <TableRow v-for="village in villages.data" :key="village.id">
                                <TableCell>{{ village.region?.name || '-' }}</TableCell>
                                <TableCell class="font-medium">{{ village.name }}</TableCell>
                                <TableCell class="text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <Button v-if="props.can?.edit" variant="outline" size="sm" as-child>
                                            <Link :href="route('master-data.village.edit', village.id)">
                                                <Pencil class="h-4 w-4" />
                                            </Link>
                                        </Button>
                                        <Button v-if="props.can?.delete" variant="destructive" size="sm" @click="deleteVillage(village.id)">
                                            <Trash2 class="h-4 w-4" />
                                        </Button>
                                    </div>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>

                    <DataPagination :meta="villages.meta" route-name="master-data.village.index" />
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
