<script setup lang="ts">
import DataPagination, { PaginationMeta } from '@/components/shared/DataPagination.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2 } from 'lucide-vue-next';
import { ref, watch } from 'vue';

interface Village {
    id: number;
    name: string;
    region_id: number;
    region?: {
        id: number;
        name: string;
    };
}

interface PaginatedVillages {
    data: Village[];
    meta: PaginationMeta;
}

const props = defineProps<{
    villages: PaginatedVillages;
    can?: { create?: boolean; edit?: boolean; delete?: boolean };
}>();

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
    if (confirm('Are you sure you want to delete this village?')) {
        router.delete(route('master-data.village.destroy', id), {
            preserveScroll: true,
        });
    }
}
</script>

<template>
    <AppLayout title="Villages">
        <div class="space-y-6 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">Villages</h1>
                    <p class="text-sm text-muted-foreground">Manage villages data</p>
                </div>
                <Button v-if="props.can?.create" as-child>
                    <Link :href="route('master-data.village.create')">
                        <Plus class="mr-2 h-4 w-4" />
                        Create Village
                    </Link>
                </Button>
            </div>

            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <CardTitle>All Villages</CardTitle>
                        <div class="w-64">
                            <Input v-model="search" type="search" placeholder="Search villages..." />
                        </div>
                    </div>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>ID</TableHead>
                                <TableHead>Name</TableHead>
                                <TableHead>Region</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-if="villages.data.length === 0">
                                <TableCell colspan="4" class="text-center text-muted-foreground"> No villages found </TableCell>
                            </TableRow>
                            <TableRow v-for="village in villages.data" :key="village.id">
                                <TableCell>{{ village.id }}</TableCell>
                                <TableCell class="font-medium">{{ village.name }}</TableCell>
                                <TableCell>{{ village.region?.name || '-' }}</TableCell>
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
