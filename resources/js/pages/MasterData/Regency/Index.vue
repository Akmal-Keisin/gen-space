<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';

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
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
}

defineProps<{
    regencies: PaginatedRegencies;
    can?: { view?: boolean };
}>();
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
                    <CardTitle>All Regencies</CardTitle>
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

                    <div v-if="regencies.last_page > 1" class="mt-4 flex items-center justify-between">
                        <p class="text-sm text-muted-foreground">Showing {{ regencies.data.length }} of {{ regencies.total }} regencies</p>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="regencies.current_page === 1"
                                @click="router.visit(route('master-data.regency.index', { page: regencies.current_page - 1 }))"
                            >
                                Previous
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="regencies.current_page === regencies.last_page"
                                @click="router.visit(route('master-data.regency.index', { page: regencies.current_page + 1 }))"
                            >
                                Next
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
