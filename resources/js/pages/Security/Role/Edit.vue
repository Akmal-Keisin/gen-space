<script setup lang="ts">
import InputError from '@/components/custom-ui/typography/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { useTrans } from '@/composables/useTrans';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';

interface PermissionGroup {
    moduleName: string;
    permissions: string[];
}

interface Role {
    id: number;
    name: string;
    permissions: string[];
}

interface Props {
    role: Role;
    permissionGroups: PermissionGroup[];
}

const props = defineProps<Props>();

const { __ } = useTrans();

const initialPermissions = (() => {
    let list = [...props.role.permissions];
    for (const group of props.permissionGroups) {
        const viewPermission = group.permissions.find((p) => p.endsWith(':view'));
        if (viewPermission && !list.includes(viewPermission)) {
            // Remove all other permissions of this group
            list = list.filter((p) => !group.permissions.includes(p) || p === viewPermission);
        }
    }
    return list;
})();

const form = useForm({
    name: props.role.name,
    permissions: initialPermissions,
});

function togglePermission(permission: string, groupPermissions: string[]) {
    const index = form.permissions.indexOf(permission);
    if (index > -1) {
        form.permissions.splice(index, 1);

        // If the view permission is deselected, also deselect all other permissions in this group
        if (permission.endsWith(':view')) {
            form.permissions = form.permissions.filter((p) => !groupPermissions.includes(p) || p === permission);
        }
    } else {
        // If it's not the view permission, make sure the view permission is selected first
        if (!permission.endsWith(':view')) {
            const viewPermission = groupPermissions.find((p) => p.endsWith(':view'));
            if (viewPermission && !form.permissions.includes(viewPermission)) {
                return;
            }
        }
        form.permissions.push(permission);
    }
}

function toggleGroupPermissions(permissions: string[]) {
    const allSelected = permissions.every((p) => form.permissions.includes(p));
    if (allSelected) {
        // Deselect all
        form.permissions = form.permissions.filter((p) => !permissions.includes(p));
    } else {
        // Select all
        permissions.forEach((p) => {
            if (!form.permissions.includes(p)) {
                form.permissions.push(p);
            }
        });
    }
}

function isGroupSelected(permissions: string[]) {
    return permissions.every((p) => form.permissions.includes(p));
}

function isPermissionSelected(permission: string) {
    return form.permissions.includes(permission);
}

function isPermissionDisabled(permission: string, groupPermissions: string[]) {
    if (permission.endsWith(':view')) {
        return false;
    }
    const viewPermission = groupPermissions.find((p) => p.endsWith(':view'));
    return viewPermission ? !form.permissions.includes(viewPermission) : false;
}

function isGroupPartiallySelected(permissions: string[]) {
    const selected = permissions.filter((p) => form.permissions.includes(p));
    return selected.length > 0 && selected.length < permissions.length;
}

function submit() {
    form.put(route('security.roles.update', props.role.id), {
        preserveScroll: true,
    });
}
</script>

<template>
    <AppLayout :title="__('role.edit_title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('security.roles.index')">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">{{ __('role.edit_title') }}</h1>
                    <p class="text-sm text-muted-foreground">{{ __('role.edit_subtitle') }}</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <Card>
                    <CardHeader>
                        <CardTitle>{{ __('role.information_card') }}</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="grid gap-4">
                            <div class="grid gap-2">
                                <Label for="name">{{ __('role.label_name') }}</Label>
                                <Input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    :placeholder="__('role.placeholder_name')"
                                    :aria-invalid="!!form.errors.name"
                                    :disabled="role.name === 'Super Admin'"
                                />
                                <InputError :message="form.errors.name" />
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <div class="space-y-4">
                    <Card v-for="group in permissionGroups" :key="group.moduleName">
                        <CardHeader>
                            <div class="flex items-center justify-between">
                                <div>
                                    <CardTitle>{{ group.moduleName }}</CardTitle>
                                    <CardDescription>{{ group.permissions.length }} permission(s)</CardDescription>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <Checkbox
                                        :id="`select-all-${group.moduleName}`"
                                        :model-value="isGroupSelected(group.permissions)"
                                        :indeterminate="isGroupPartiallySelected(group.permissions)"
                                        @update:model-value="toggleGroupPermissions(group.permissions)"
                                    />
                                    <Label :for="`select-all-${group.moduleName}`" class="font-normal">{{ __('role.select_all') }}</Label>
                                </div>
                            </div>
                        </CardHeader>
                        <CardContent>
                            <Table>
                                <TableHeader>
                                    <TableRow>
                                        <TableHead class="w-12"></TableHead>
                                        <TableHead>{{ __('permission.label_name') }}</TableHead>
                                    </TableRow>
                                </TableHeader>
                                <TableBody>
                                    <TableRow v-for="permission in group.permissions" :key="permission">
                                        <TableCell>
                                            <Checkbox
                                                :id="permission"
                                                :model-value="isPermissionSelected(permission)"
                                                :disabled="isPermissionDisabled(permission, group.permissions)"
                                                @update:model-value="togglePermission(permission, group.permissions)"
                                            />
                                        </TableCell>
                                        <TableCell>
                                            <Label
                                                :for="permission"
                                                :class="[
                                                    'font-mono text-sm font-normal',
                                                    isPermissionDisabled(permission, group.permissions)
                                                        ? 'cursor-not-allowed opacity-50'
                                                        : 'cursor-pointer',
                                                ]"
                                            >
                                                {{ permission }}
                                            </Label>
                                        </TableCell>
                                    </TableRow>
                                </TableBody>
                            </Table>
                        </CardContent>
                    </Card>
                </div>

                <div class="flex items-center gap-4">
                    <Button type="submit" :disabled="form.processing">{{ __('role.button_update') }}</Button>
                    <Button variant="outline" type="button" as-child>
                        <Link :href="route('security.roles.index')">{{ __('role.button_cancel') }}</Link>
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
