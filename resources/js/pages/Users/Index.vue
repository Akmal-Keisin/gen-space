<script setup lang="ts">
import ImportUsersDialog from '@/components/ImportUsersDialog.vue';
import DataPagination, { PaginationMeta } from '@/components/shared/DataPagination.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { Eye, Pencil, Plus, Trash2, Upload } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';

interface User {
    id: number;
    name: string;
    phone_number: string;
    group_id: number | null;
    group?: {
        id: number;
        name: string;
        village?: {
            id: number;
            name: string;
        };
    };
}

interface PaginatedUsers {
    data: User[];
    meta: PaginationMeta;
}

const props = defineProps<{
    users: PaginatedUsers;
    can?: { create?: boolean; edit?: boolean; delete?: boolean; detail?: boolean };
}>();

const search = ref('');
const showImportDialog = ref(false);

// Check for flash messages from page props
const page = usePage();
const flash = computed(() => page.props.flash as any);
const importErrors = computed(() => page.props.import_errors as string[] | undefined);

watch(search, (value) => {
    router.get(
        route('master-data.users.index'),
        { search: value },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['users'],
        },
    );
});

function deleteUser(id: number) {
    if (confirm('Are you sure you want to delete this user?')) {
        router.delete(route('master-data.users.destroy', id), {
            preserveScroll: true,
        });
    }
}
</script>

<template>
    <AppLayout title="Users">
        <div class="space-y-6 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">Users</h1>
                    <p class="text-sm text-muted-foreground">Manage users and their data</p>
                </div>
                <div class="flex gap-2">
                    <Button v-if="props.can?.create" variant="outline" @click="showImportDialog = true">
                        <Upload class="mr-2 h-4 w-4" />
                        Import Users
                    </Button>
                    <Button v-if="props.can?.create" as-child>
                        <Link :href="route('master-data.users.create')">
                            <Plus class="mr-2 h-4 w-4" />
                            Create User
                        </Link>
                    </Button>
                </div>
            </div>

            <!-- Flash Messages -->
            <div v-if="flash?.success" class="rounded-lg border bg-green-50 p-4 dark:bg-green-950">
                <p class="text-sm text-green-800 dark:text-green-200">{{ flash.success }}</p>
            </div>
            <div v-if="flash?.warning" class="rounded-lg border bg-amber-50 p-4 dark:bg-amber-950">
                <p class="text-sm text-amber-800 dark:text-amber-200">{{ flash.warning }}</p>
            </div>
            <div v-if="flash?.error" class="rounded-lg border bg-red-50 p-4 dark:bg-red-950">
                <p class="text-sm text-red-800 dark:text-red-200">{{ flash.error }}</p>
            </div>

            <!-- Import Errors -->
            <div v-if="importErrors && importErrors.length > 0" class="rounded-lg border bg-red-50 p-4 dark:bg-red-950">
                <h3 class="mb-2 font-medium text-red-900 dark:text-red-100">Import Errors:</h3>
                <ul class="max-h-64 list-inside list-disc space-y-1 overflow-y-auto text-sm text-red-800 dark:text-red-200">
                    <li v-for="(error, index) in importErrors" :key="index">{{ error }}</li>
                </ul>
            </div>

            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <CardTitle>All Users</CardTitle>
                        <div class="w-64">
                            <Input v-model="search" type="search" placeholder="Search users..." />
                        </div>
                    </div>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>ID</TableHead>
                                <TableHead>Name</TableHead>
                                <TableHead>Phone</TableHead>
                                <TableHead>Group</TableHead>
                                <TableHead>Village</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-if="users.data.length === 0">
                                <TableCell colspan="5" class="text-center text-muted-foreground"> No users found </TableCell>
                            </TableRow>
                            <TableRow v-for="user in users.data" :key="user.id">
                                <TableCell>{{ user.id }}</TableCell>
                                <TableCell class="font-medium">{{ user.name }}</TableCell>
                                <TableCell>{{ user.phone_number }}</TableCell>
                                <TableCell>{{ user.group?.name || '-' }}</TableCell>
                                <TableCell>{{ user.group?.village?.name || '-' }}</TableCell>
                                <TableCell class="text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <Button v-if="props.can?.detail" variant="outline" size="sm" as-child>
                                            <Link :href="route('master-data.users.show', user.id)">
                                                <Eye class="h-4 w-4" />
                                            </Link>
                                        </Button>
                                        <Button v-if="props.can?.edit" variant="outline" size="sm" as-child>
                                            <Link :href="route('master-data.users.edit', user.id)">
                                                <Pencil class="h-4 w-4" />
                                            </Link>
                                        </Button>
                                        <Button v-if="props.can?.delete" variant="destructive" size="sm" @click="deleteUser(user.id)">
                                            <Trash2 class="h-4 w-4" />
                                        </Button>
                                    </div>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>

                    <DataPagination :meta="users.meta" route-name="master-data.users.index" />
                </CardContent>
            </Card>
        </div>

        <!-- Import Dialog -->
        <ImportUsersDialog v-model:open="showImportDialog" />
    </AppLayout>
</template>
