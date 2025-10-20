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
    meta: PaginationMeta;
}

const props = defineProps<{
    groups: PaginatedGroups;
    can?: { create?: boolean; edit?: boolean; delete?: boolean };
}>();

const search = ref('');

watch(search, (value) => {
    router.get(
        route('master-data.group.index'),
        { search: value },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['groups'],
        },
    );
});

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
                    <div class="flex items-center justify-between">
                        <CardTitle>All Groups</CardTitle>
                        <div class="w-64">
                            <Input v-model="search" type="search" placeholder="Search groups..." />
                        </div>
                    </div>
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

                    <DataPagination :meta="groups.meta" route-name="master-data.group.index" />
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
