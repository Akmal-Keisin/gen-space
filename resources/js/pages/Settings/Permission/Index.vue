<script setup lang="ts">
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';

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
</script>

<template>
    <AppLayout title="Permissions">
        <div class="space-y-6 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">Permissions</h1>
                    <p class="text-sm text-muted-foreground">View all available system permissions</p>
                </div>
            </div>

            <div class="space-y-4">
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
                                    <TableHead>Permission</TableHead>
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
