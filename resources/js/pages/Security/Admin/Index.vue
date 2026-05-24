<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Empty, EmptyContent, EmptyDescription, EmptyHeader, EmptyMedia, EmptyTitle } from '@/components/ui/empty';
import { Input } from '@/components/ui/input';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { useTrans } from '@/composables/useTrans';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { Edit, Eye, Plus, Search, Trash2 } from 'lucide-vue-next';
import { ref, watch } from 'vue';

interface Admin {
    id: number;
    name: string;
    username: string;
    roles_names: string[];
    created_at: string;
}

interface Props {
    admins: {
        data: Admin[];
        links: any[];
        meta: any;
    };
    can: {
        create: boolean;
        edit: boolean;
        delete: boolean;
        detail: boolean;
    };
}

defineProps<Props>();

const { __ } = useTrans();
const search = ref('');
const debounceTimer = ref<number | null>(null);

watch(search, (value) => {
    if (debounceTimer.value) {
        clearTimeout(debounceTimer.value);
    }
    debounceTimer.value = setTimeout(() => {
        router.get(route('security.admins.index'), { search: value }, { preserveState: true, replace: true });
    }, 300);
});

function deleteAdmin(admin: Admin) {
    if (confirm(__('admin.delete_confirm'))) {
        router.delete(route('security.admins.destroy', admin.id));
    }
}
</script>

<template>
    <AppLayout :title="__('admin.title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">{{ __('admin.title') }}</h1>
                    <p class="text-sm text-muted-foreground">{{ __('admin.subtitle') }}</p>
                </div>
                <Button v-if="can.create" as-child>
                    <Link :href="route('security.admins.create')">
                        <Plus class="mr-2 h-4 w-4" />
                        {{ __('admin.button_create') }}
                    </Link>
                </Button>
            </div>

            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <div>
                            <CardTitle>{{ __('admin.all_admins') }}</CardTitle>
                        </div>
                        <div class="w-64">
                            <div class="relative">
                                <Search class="absolute top-2.5 left-2 h-4 w-4 text-muted-foreground" />
                                <Input v-model="search" :placeholder="__('admin.search_placeholder')" class="pl-8" />
                            </div>
                        </div>
                    </div>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>{{ __('admin.label_name') }}</TableHead>
                                <TableHead>Username</TableHead>
                                <TableHead>{{ __('admin.label_roles') }}</TableHead>
                                <TableHead>Created</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-if="admins.data.length === 0">
                                <TableCell colspan="5" class="p-0">
                                    <Empty class="rounded-none border-none">
                                        <EmptyContent>
                                            <EmptyMedia variant="icon">
                                                <Search class="size-6 text-muted-foreground" />
                                            </EmptyMedia>
                                            <EmptyHeader>
                                                <EmptyTitle>{{ __('admin.no_data') }}</EmptyTitle>
                                                <EmptyDescription>
                                                    {{ __('common.no_data_description') }}
                                                </EmptyDescription>
                                            </EmptyHeader>
                                        </EmptyContent>
                                    </Empty>
                                </TableCell>
                            </TableRow>
                            <TableRow v-for="admin in admins.data" :key="admin.id">
                                <TableCell class="font-medium">{{ admin.name }}</TableCell>
                                <TableCell class="font-mono text-sm">{{ admin.username }}</TableCell>
                                <TableCell>
                                    <div class="flex flex-wrap gap-1">
                                        <span
                                            v-for="role in admin.roles_names"
                                            :key="role"
                                            class="inline-flex items-center rounded-md bg-secondary px-2 py-1 text-xs font-medium text-secondary-foreground"
                                        >
                                            {{ role }}
                                        </span>
                                        <span v-if="admin.roles_names.length === 0" class="text-sm text-muted-foreground">No roles</span>
                                    </div>
                                </TableCell>
                                <TableCell>{{ new Date(admin.created_at).toLocaleDateString() }}</TableCell>
                                <TableCell class="text-right">
                                    <div class="flex justify-end gap-2">
                                        <Button v-if="can.detail" variant="outline" size="icon" as-child>
                                            <Link :href="route('security.admins.show', admin.id)">
                                                <Eye class="h-4 w-4" />
                                            </Link>
                                        </Button>
                                        <Button v-if="can.edit" variant="outline" size="icon" as-child>
                                            <Link :href="route('security.admins.edit', admin.id)">
                                                <Edit class="h-4 w-4" />
                                            </Link>
                                        </Button>
                                        <Button
                                            v-if="can.delete && !admin.roles_names.includes('Super Admin')"
                                            variant="outline"
                                            size="icon"
                                            @click="deleteAdmin(admin)"
                                        >
                                            <Trash2 class="h-4 w-4" />
                                        </Button>
                                    </div>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>

                    <!-- Pagination -->
                    <div v-if="admins.meta.last_page > 1" class="mt-4 flex items-center justify-between">
                        <div class="text-sm text-muted-foreground">
                            Showing {{ admins.meta.from }} to {{ admins.meta.to }} of {{ admins.meta.total }} results
                        </div>
                        <div class="flex gap-2">
                            <Button
                                v-for="link in admins.links"
                                :key="link.label"
                                :variant="link.active ? 'default' : 'outline'"
                                size="sm"
                                :disabled="!link.url"
                                @click="link.url && router.visit(link.url)"
                            >
                                <span v-html="link.label"></span>
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
