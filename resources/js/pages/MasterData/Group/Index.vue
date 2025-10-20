<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2 } from 'lucide-vue-next';

interface Group {
    id: number;
    name: string;
    village_id: number;
    village?: {
        id: number;
        name: string;
    };
}

interface PaginatedGroups {
    data: Group[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
}

const props = defineProps<{
    groups: PaginatedGroups;
    can?: { create?: boolean; edit?: boolean; delete?: boolean };
}>();

function deleteGroup(id: number) {
    if (confirm('Are you sure you want to delete this group?')) {
        router.delete(route('master-data.group.destroy', id), {
            preserveScroll: true,
        });
    }
}
</script>

<template>
    <AppLayout title="Groups">
        <div class="space-y-6 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">Groups</h1>
                    <p class="text-sm text-muted-foreground">Manage groups data</p>
                </div>
                <Button v-if="props.can?.create" as-child>
                    <Link :href="route('master-data.group.create')">
                        <Plus class="mr-2 h-4 w-4" />
                        Create Group
                    </Link>
                </Button>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>All Groups</CardTitle>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>ID</TableHead>
                                <TableHead>Name</TableHead>
                                <TableHead>Village</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-if="groups.data.length === 0">
                                <TableCell colspan="4" class="text-center text-muted-foreground"> No groups found </TableCell>
                            </TableRow>
                            <TableRow v-for="group in groups.data" :key="group.id">
                                <TableCell>{{ group.id }}</TableCell>
                                <TableCell class="font-medium">{{ group.name }}</TableCell>
                                <TableCell>{{ group.village?.name || '-' }}</TableCell>
                                <TableCell class="text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <Button v-if="props.can?.edit" variant="outline" size="sm" as-child>
                                            <Link :href="route('master-data.group.edit', group.id)">
                                                <Pencil class="h-4 w-4" />
                                            </Link>
                                        </Button>
                                        <Button v-if="props.can?.delete" variant="destructive" size="sm" @click="deleteGroup(group.id)">
                                            <Trash2 class="h-4 w-4" />
                                        </Button>
                                    </div>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>

                    <div v-if="groups.last_page > 1" class="mt-4 flex items-center justify-between">
                        <p class="text-sm text-muted-foreground">Showing {{ groups.data.length }} of {{ groups.total }} groups</p>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="groups.current_page === 1"
                                @click="router.visit(route('master-data.group.index', { page: groups.current_page - 1 }))"
                            >
                                Previous
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="groups.current_page === groups.last_page"
                                @click="router.visit(route('master-data.group.index', { page: groups.current_page + 1 }))"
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
