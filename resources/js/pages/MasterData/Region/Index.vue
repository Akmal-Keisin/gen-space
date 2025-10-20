<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2 } from 'lucide-vue-next';

interface Region {
    id: number;
    name: string;
    regency_id: number;
    regency?: {
        id: number;
        regency: string;
        type: string;
        province?: {
            id: number;
            province: string;
        };
    };
}

interface PaginatedRegions {
    data: Region[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
}

const props = defineProps<{
    regions: PaginatedRegions;
    can?: { create?: boolean; edit?: boolean; delete?: boolean };
}>();

function deleteRegion(id: number) {
    if (confirm('Are you sure you want to delete this region?')) {
        router.delete(route('master-data.region.destroy', id), {
            preserveScroll: true,
        });
    }
}
</script>

<template>
    <AppLayout title="Regions">
        <div class="space-y-6 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">Regions</h1>
                    <p class="text-sm text-muted-foreground">Manage regions data</p>
                </div>
                <Button v-if="props.can?.create" as-child>
                    <Link :href="route('master-data.region.create')">
                        <Plus class="mr-2 h-4 w-4" />
                        Create Region
                    </Link>
                </Button>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>All Regions</CardTitle>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>ID</TableHead>
                                <TableHead>Name</TableHead>
                                <TableHead>Regency</TableHead>
                                <TableHead>Province</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-if="regions.data.length === 0">
                                <TableCell colspan="5" class="text-center text-muted-foreground"> No regions found </TableCell>
                            </TableRow>
                            <TableRow v-for="region in regions.data" :key="region.id">
                                <TableCell>{{ region.id }}</TableCell>
                                <TableCell class="font-medium">{{ region.name }}</TableCell>
                                <TableCell>{{ region.regency?.regency || '-' }}</TableCell>
                                <TableCell>{{ region.regency?.province?.province || '-' }}</TableCell>
                                <TableCell class="text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <Button v-if="props.can?.edit" variant="outline" size="sm" as-child>
                                            <Link :href="route('master-data.region.edit', region.id)">
                                                <Pencil class="h-4 w-4" />
                                            </Link>
                                        </Button>
                                        <Button v-if="props.can?.delete" variant="destructive" size="sm" @click="deleteRegion(region.id)">
                                            <Trash2 class="h-4 w-4" />
                                        </Button>
                                    </div>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>

                    <div v-if="regions.last_page > 1" class="mt-4 flex items-center justify-between">
                        <p class="text-sm text-muted-foreground">Showing {{ regions.data.length }} of {{ regions.total }} regions</p>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="regions.current_page === 1"
                                @click="router.visit(route('master-data.region.index', { page: regions.current_page - 1 }))"
                            >
                                Previous
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="regions.current_page === regions.last_page"
                                @click="router.visit(route('master-data.region.index', { page: regions.current_page + 1 }))"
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
