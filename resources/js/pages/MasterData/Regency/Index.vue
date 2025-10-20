<script setup lang="ts">
import DataPagination, { PaginationMeta } from '@/components/shared/DataPagination.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

interface Regency {
    id: number;
    regency: string;
    type: string;
    province_id: number;
    province?: {
        id: number;
        province: string;
    };
    created_at?: string;
}

interface PaginatedRegencies {
    data: Regency[];
    meta: PaginationMeta;
}

defineProps<{
    regencies: PaginatedRegencies;
    can?: { view?: boolean };
}>();

const search = ref('');

watch(search, (value) => {
    router.get(
        route('master-data.regency.index'),
        { search: value },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['regencies'],
        },
    );
});
</script>

<template>
    <AppLayout title="Regencies">
        <div class="space-y-6 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">Regencies</h1>
                    <p class="text-sm text-muted-foreground">View all regencies data</p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <CardTitle>All Regencies</CardTitle>
                        <div class="w-64">
                            <Input v-model="search" type="search" placeholder="Search regencies..." />
                        </div>
                    </div>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>ID</TableHead>
                                <TableHead>Regency Name</TableHead>
                                <TableHead>Type</TableHead>
                                <TableHead>Province</TableHead>
                                <TableHead>Created At</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-if="regencies.data.length === 0">
                                <TableCell colspan="5" class="text-center text-muted-foreground"> No regencies found </TableCell>
                            </TableRow>
                            <TableRow v-for="regency in regencies.data" :key="regency.id">
                                <TableCell>{{ regency.id }}</TableCell>
                                <TableCell class="font-medium">{{ regency.regency }}</TableCell>
                                <TableCell>{{ regency.type }}</TableCell>
                                <TableCell>{{ regency.province?.province || '-' }}</TableCell>
                                <TableCell>{{ regency.created_at || '-' }}</TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>

                    <DataPagination :meta="regencies.meta" route-name="master-data.regency.index" />
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
