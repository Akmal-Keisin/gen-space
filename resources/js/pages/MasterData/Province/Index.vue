<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';

interface Province {
    id: number;
    province: string;
    created_at?: string;
}

interface PaginatedProvinces {
    data: Province[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
}

defineProps<{
    provinces: PaginatedProvinces;
    can?: { view?: boolean };
}>();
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
                    <CardTitle>All Provinces</CardTitle>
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

                    <div v-if="provinces.last_page > 1" class="mt-4 flex items-center justify-between">
                        <p class="text-sm text-muted-foreground">Showing {{ provinces.data.length }} of {{ provinces.total }} provinces</p>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="provinces.current_page === 1"
                                @click="router.visit(route('master-data.province.index', { page: provinces.current_page - 1 }))"
                            >
                                Previous
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="provinces.current_page === provinces.last_page"
                                @click="router.visit(route('master-data.province.index', { page: provinces.current_page + 1 }))"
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
