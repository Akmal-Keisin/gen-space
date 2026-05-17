<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Empty, EmptyContent, EmptyDescription, EmptyHeader, EmptyMedia, EmptyTitle } from '@/components/ui/empty';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { useTrans } from '@/composables/useTrans';
import { Link, router } from '@inertiajs/vue3';
import { Edit, Plus, Search, Trash2 } from 'lucide-vue-next';
import { ref, watch } from 'vue';

interface Role {
    id: number;
    name: string;
    guard_name: string;
    permissions_count: number;
    created_at: string;
}

interface Props {
    roles: {
        data: Role[];
        links: any[];
        meta: any;
    };
    can: {
        create: boolean;
        edit: boolean;
        delete: boolean;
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
        router.get(route('security.roles.index'), { search: value }, { preserveState: true, replace: true });
    }, 300);
});

function deleteRole(role: Role) {
    if (confirm(__('role.delete_confirm'))) {
        router.delete(route('security.roles.destroy', role.id));
    }
}
</script>

<template>
    <AppLayout :title="__('role.title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">{{ __('role.title') }}</h1>
                    <p class="text-sm text-muted-foreground">{{ __('role.subtitle') }}</p>
                </div>
                <Button v-if="can.create" as-child>
                    <Link :href="route('security.roles.create')">
                        <Plus class="mr-2 h-4 w-4" />
                        {{ __('role.button_create') }}
                    </Link>
                </Button>
            </div>

            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <div>
                            <CardTitle>{{ __('role.all_roles') }}</CardTitle>
                        </div>
                        <div class="w-64">
                            <div class="relative">
                                <Search class="absolute top-2.5 left-2 h-4 w-4 text-muted-foreground" />
                                <Input v-model="search" :placeholder="__('role.search_placeholder')" class="pl-8" />
                            </div>
                        </div>
                    </div>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>{{ __('role.label_name') }}</TableHead>
                                <TableHead>{{ __('role.permissions_card') }}</TableHead>
                                <TableHead>Created</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-if="roles.data.length === 0">
                                <TableCell colspan="4" class="p-0">
                                    <Empty class="rounded-none border-none">
                                        <EmptyContent>
                                            <EmptyMedia variant="icon">
                                                <Search class="size-6 text-muted-foreground" />
                                            </EmptyMedia>
                                            <EmptyHeader>
                                                <EmptyTitle>{{ __('role.no_data') }}</EmptyTitle>
                                                <EmptyDescription>
                                                    {{ __('common.no_data_description') }}
                                                </EmptyDescription>
                                            </EmptyHeader>
                                        </EmptyContent>
                                    </Empty>
                                </TableCell>
                            </TableRow>
                            <TableRow v-for="role in roles.data" :key="role.id">
                                <TableCell class="font-medium">{{ role.name }}</TableCell>
                                <TableCell>{{ role.permissions_count }} permission(s)</TableCell>
                                <TableCell>{{ new Date(role.created_at).toLocaleDateString() }}</TableCell>
                                <TableCell class="text-right">
                                    <div class="flex justify-end gap-2">
                                        <Button v-if="can.edit && role.name !== 'Super Admin'" variant="outline" size="icon" as-child>
                                            <Link :href="route('security.roles.edit', role.id)">
                                                <Edit class="h-4 w-4" />
                                            </Link>
                                        </Button>
                                        <Button
                                            v-if="can.delete && role.name !== 'Super Admin'"
                                            variant="outline"
                                            size="icon"
                                            @click="deleteRole(role)"
                                        >
                                            <Trash2 class="h-4 w-4" />
                                        </Button>
                                    </div>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>

                    <!-- Pagination -->
                    <div v-if="roles.meta.last_page > 1" class="mt-4 flex items-center justify-between">
                        <div class="text-sm text-muted-foreground">
                            Showing {{ roles.meta.from }} to {{ roles.meta.to }} of {{ roles.meta.total }} results
                        </div>
                        <div class="flex gap-2">
                            <Button
                                v-for="link in roles.links"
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
