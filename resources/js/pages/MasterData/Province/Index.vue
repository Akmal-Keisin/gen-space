<script setup lang="ts">
import DataPagination, { PaginationMeta } from '@/components/shared/DataPagination.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

interface Province {
    id: number;
    province: string;
    created_at?: string;
}

interface PaginatedProvinces {
    data: Province[];
    meta: PaginationMeta;
}

defineProps<{
    provinces: PaginatedProvinces;
    can?: { view?: boolean };
}>();

const search = ref('');

watch(search, (value) => {
    router.get(
        route('master-data.province.index'),
        { search: value },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['provinces'],
        },
    );
});
</script>

<template>
    <AppLayout title="Provinces">
        <div class="space-y-6 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">Provinces</h1>
                    <p class="text-sm text-muted-foreground">View all provinces data</p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <CardTitle>All Provinces</CardTitle>
                        <div class="w-64">
                            <Input v-model="search" type="search" placeholder="Search provinces..." />
                        </div>
                    </div>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>ID</TableHead>
                                <TableHead>Province Name</TableHead>
                                <TableHead>Created At</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-if="provinces.data.length === 0">
                                <TableCell colspan="3" class="text-center text-muted-foreground"> No provinces found </TableCell>
                            </TableRow>
                            <TableRow v-for="province in provinces.data" :key="province.id">
                                <TableCell>{{ province.id }}</TableCell>
                                <TableCell class="font-medium">{{ province.province }}</TableCell>
                                <TableCell>{{ province.created_at || '-' }}</TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>

                    <DataPagination :meta="provinces.meta" route-name="master-data.province.index" />
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
