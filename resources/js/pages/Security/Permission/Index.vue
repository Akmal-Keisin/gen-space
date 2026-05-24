<script setup lang="ts">
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Empty, EmptyContent, EmptyDescription, EmptyHeader, EmptyMedia, EmptyTitle } from '@/components/ui/empty';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { useTrans } from '@/composables/useTrans';
import AppLayout from '@/layouts/AppLayout.vue';
import { Search } from 'lucide-vue-next';

interface PermissionGroup {
    moduleName: string;
    permissions: string[];
}

defineProps<{
    permissionGroups: PermissionGroup[];
    can: {
        view: boolean;
    };
}>();

const { __ } = useTrans();
</script>

<template>
    <AppLayout :title="__('permission.title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">{{ __('permission.title') }}</h1>
                    <p class="text-sm text-muted-foreground">{{ __('permission.subtitle') }}</p>
                </div>
            </div>

            <div class="space-y-4">
                <Card v-if="permissionGroups.length === 0">
                    <CardContent class="p-0">
                        <Empty class="rounded-none border-none">
                            <EmptyContent>
                                <EmptyMedia variant="icon">
                                    <Search class="size-6 text-muted-foreground" />
                                </EmptyMedia>
                                <EmptyHeader>
                                    <EmptyTitle>{{ __('permission.no_data') }}</EmptyTitle>
                                    <EmptyDescription>
                                        {{ __('common.no_data_description') }}
                                    </EmptyDescription>
                                </EmptyHeader>
                            </EmptyContent>
                        </Empty>
                    </CardContent>
                </Card>

                <Card v-for="group in permissionGroups" :key="group.moduleName">
                    <CardHeader>
                        <CardTitle>{{ group.moduleName }}</CardTitle>
                        <CardDescription>{{ group.permissions.length }} permission(s) available</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>#</TableHead>
                                    <TableHead>{{ __('permission.label_name') }}</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow v-for="(permission, index) in group.permissions" :key="permission">
                                    <TableCell class="w-12">{{ index + 1 }}</TableCell>
                                    <TableCell class="font-mono text-sm">{{ permission }}</TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
