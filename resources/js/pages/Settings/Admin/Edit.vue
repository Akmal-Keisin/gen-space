<script setup lang="ts">
import InputError from '@/components/custom-ui/typography/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';

interface Role {
    id: number;
    name: string;
}

interface DomainType {
    value: string;
    label: string;
}

interface Admin {
    id: number;
    name: string;
    username: string;
    domain_type?: string;
    roles: Role[];
    roles_names: string[];
    created_at: string;
}

interface Props {
    roles: Role[];
    domain_types: DomainType[];
    admin: Admin;
}

const props = defineProps<Props>();

const form = useForm({
    name: props.admin.name,
    username: props.admin.username,
    domain_type: props.admin?.domain_type ?? '',
    password: '',
    password_confirmation: '',
    roles: props.admin.roles.map((role) => role.id) ?? [],
});

function toggleRole(roleId: number) {
    const index = form.roles.indexOf(roleId);
    if (index > -1) {
        form.roles.splice(index, 1);
    } else {
        form.roles.push(roleId);
    }
}

function submit() {
    form.put(route('settings.admins.update', props.admin.id), {
        preserveScroll: true,
    });
}
</script>

<template>
    <AppLayout title="Edit Admin">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('settings.admins.index')">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">Edit Admin</h1>
                    <p class="text-sm text-muted-foreground">Update admin details and credentials</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <Card>
                    <CardHeader>
                        <CardTitle>Admin Information</CardTitle>
                        <CardDescription>Basic admin details and credentials</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="name">Full Name <span class="text-destructive">*</span></Label>
                                <Input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    placeholder="Enter full name"
                                    required
                                    :aria-invalid="!!form.errors.name"
                                />
                                <InputError :message="form.errors.name" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="username">Username <span class="text-destructive">*</span></Label>
                                <Input
                                    id="username"
                                    v-model="form.username"
                                    type="text"
                                    placeholder="Enter username"
                                    required
                                    :aria-invalid="!!form.errors.username"
                                />
                                <InputError :message="form.errors.username" />
                            </div>

                            <div class="grid gap-2" v-if="!admin.roles_names.includes('Super Admin')">
                                <Label for="domain_type">Domain Type <span class="text-destructive">*</span></Label>
                                <select
                                    id="domain_type"
                                    v-model="form.domain_type"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    required
                                    :aria-invalid="!!form.errors.domain_type"
                                >
                                    <option value="">Select domain type</option>
                                    <option v-for="domain_type in domain_types" :key="domain_type.value" :value="domain_type.value">
                                        {{ domain_type.label }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.domain_type" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="password">Password</Label>
                                <Input
                                    id="password"
                                    v-model="form.password"
                                    type="password"
                                    placeholder="Enter password"
                                    :aria-invalid="!!form.errors.password"
                                />
                                <InputError :message="form.errors.password" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="password_confirmation">Confirm Password</Label>
                                <Input
                                    id="password_confirmation"
                                    v-model="form.password_confirmation"
                                    type="password"
                                    placeholder="Confirm password"
                                    :aria-invalid="!!form.errors.password"
                                />
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <Card v-if="!admin.roles_names.includes('Super Admin')">
                    <CardHeader>
                        <CardTitle>Roles</CardTitle>
                        <CardDescription>Assign roles to this admin</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-3">
                            <div v-for="role in roles" :key="role.id" class="flex items-center space-x-2">
                                <Checkbox
                                    :id="`role-${role.id}`"
                                    :model-value="form.roles.includes(role.id)"
                                    @update:model-value="toggleRole(role.id)"
                                />
                                <Label :for="`role-${role.id}`" class="cursor-pointer font-normal">
                                    {{ role.name }}
                                </Label>
                            </div>
                            <InputError :message="form.errors.roles" />
                        </div>
                    </CardContent>
                </Card>

                <div class="flex items-center gap-4">
                    <Button type="submit" :disabled="form.processing">Update Admin</Button>
                    <Button variant="outline" type="button" as-child>
                        <Link :href="route('settings.admins.index')">Cancel</Link>
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
