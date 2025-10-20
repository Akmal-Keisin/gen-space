<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2 } from 'lucide-vue-next';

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
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
}

const props = defineProps<{
    villages: PaginatedVillages;
    can?: { create?: boolean; edit?: boolean; delete?: boolean };
}>();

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
                    <CardTitle>All Villages</CardTitle>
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

                    <div v-if="villages.last_page > 1" class="mt-4 flex items-center justify-between">
                        <p class="text-sm text-muted-foreground">Showing {{ villages.data.length }} of {{ villages.total }} villages</p>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="villages.current_page === 1"
                                @click="router.visit(route('master-data.village.index', { page: villages.current_page - 1 }))"
                            >
                                Previous
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="villages.current_page === villages.last_page"
                                @click="router.visit(route('master-data.village.index', { page: villages.current_page + 1 }))"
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
