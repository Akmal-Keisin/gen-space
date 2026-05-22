<script setup lang="ts">
import InputError from '@/components/custom-ui/typography/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useTrans } from '@/composables/useTrans';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { computed, watch } from 'vue';

interface Role {
    id: number;
    name: string;
}

interface Region {
    id: number;
    name: string;
}

interface Village {
    id: number;
    name: string;
}

interface Group {
    id: number;
    name: string;
    village_id: number;
}

interface ManageableType {
    value: string;
    label: string;
}

interface Admin {
    id: number;
    name: string;
    username: string;
    manageable_type?: string;
    manageable_id?: number;
    roles: Role[];
    roles_names: string[];
    created_at: string;
}

interface Props {
    roles: Role[];
    manageable_types: ManageableType[];
    regions: Region[];
    villages: Village[];
    groups: Group[];
    admin: Admin;
}

const props = defineProps<Props>();
const { __ } = useTrans();

const form = useForm({
    name: props.admin.name,
    username: props.admin.username,
    manageable_type: props.admin?.manageable_type ?? '',
    region_id: props.admin?.manageable_type == 'region' ? (props.admin.manageable_id ?? '') : '',
    village_id: props.admin?.manageable_type == 'village' || props.admin?.manageable_type == 'group' ? (props.admin.manageable_id ?? '') : '',
    group_id: props.admin?.manageable_type == 'group' ? (props.admin.manageable_id ?? '') : '',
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

const filteredGroups = computed(() => {
    if (!props.groups) return [] as { id: number; name: string; village_id: number }[];
    if (!form.village_id) return props.groups;
    const villageId = Number(form.village_id);
    return props.groups.filter((v) => v.village_id === villageId);
});

watch(
    () => form.manageable_type,
    () => {
        form.region_id = '' as any;
        form.village_id = '' as any;
        form.group_id = '' as any;
    },
);

watch(
    () => form.village_id,
    () => {
        if (!props.groups.find((v) => v.village_id === Number(form.village_id))) {
            form.group_id = '' as any;
        }
    },
);

function submit() {
    form.put(route('security.admins.update', props.admin.id), {
        preserveScroll: true,
    });
}
</script>

<template>
    <AppLayout :title="__('admin.edit_title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('security.admins.index')">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">{{ __('admin.edit_title') }}</h1>
                    <p class="text-sm text-muted-foreground">{{ __('admin.edit_subtitle') }}</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <Card>
                    <CardHeader>
                        <CardTitle>{{ __('admin.information_card') }}</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="name">{{ __('admin.label_name') }} <span class="text-destructive">*</span></Label>
                                <Input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    :placeholder="__('admin.placeholder_name')"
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
                                <Label for="manageable_type">{{ __('admin.label_manageable_type') }} <span class="text-destructive">*</span></Label>
                                <select
                                    id="manageable_type"
                                    v-model="form.manageable_type"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    required
                                    :aria-invalid="!!form.errors.manageable_type"
                                >
                                    <option value="">{{ __('admin.placeholder_manageable_type') }}</option>
                                    <option v-for="manageable_type in manageable_types" :key="manageable_type.value" :value="manageable_type.value">
                                        {{ manageable_type.label }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.manageable_type" />
                            </div>

                            <div class="grid gap-2" v-if="form.manageable_type == 'region'">
                                <Label for="region_id">{{ __('admin.label_layer_region') }} <span class="text-destructive">*</span></Label>
                                <select
                                    id="region_id"
                                    v-model="form.region_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    required
                                    :aria-invalid="!!form.errors.region_id"
                                >
                                    <option value="">{{ __('admin.placeholder_assign_regions') }}</option>
                                    <option v-for="region in regions" :key="region.id" :value="region.id">
                                        {{ region.name }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.region_id" />
                            </div>

                            <div class="grid gap-2" v-if="form.manageable_type == 'village' || form.manageable_type == 'group'">
                                <Label for="village_id">{{ __('admin.label_layer_village') }} <span class="text-destructive">*</span></Label>
                                <select
                                    id="village_id"
                                    v-model="form.village_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    required
                                    :aria-invalid="!!form.errors.village_id"
                                >
                                    <option value="">{{ __('admin.placeholder_assign_villages') }}</option>
                                    <option v-for="village in villages" :key="village.id" :value="village.id">
                                        {{ village.name }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.village_id" />
                            </div>

                            <div class="grid gap-2" v-if="form.manageable_type == 'group'">
                                <Label for="group_id">Group <span class="text-destructive">*</span></Label>
                                <select
                                    id="group_id"
                                    v-model="form.group_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    required
                                    :aria-invalid="!!form.errors.group_id"
                                >
                                    <option value="">Select group domain</option>
                                    <option v-for="group in filteredGroups" :key="group.id" :value="group.id">
                                        {{ group.name }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.group_id" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="password">{{ __('admin.label_new_password') }}</Label>
                                <Input
                                    id="password"
                                    v-model="form.password"
                                    type="password"
                                    :placeholder="__('admin.placeholder_new_password')"
                                    :aria-invalid="!!form.errors.password"
                                />
                                <InputError :message="form.errors.password" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="password_confirmation">{{ __('admin.label_new_password_confirmation') }}</Label>
                                <Input
                                    id="password_confirmation"
                                    v-model="form.password_confirmation"
                                    type="password"
                                    :placeholder="__('admin.placeholder_new_password_confirmation')"
                                    :aria-invalid="!!form.errors.password"
                                />
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <Card v-if="!admin.roles_names.includes('Super Admin')">
                    <CardHeader>
                        <CardTitle>{{ __('admin.label_roles') }}</CardTitle>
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
                    <Button type="submit" :disabled="form.processing">{{ __('admin.button_update') }}</Button>
                    <Button variant="outline" type="button" as-child>
                        <Link :href="route('security.admins.index')">{{ __('admin.button_cancel') }}</Link>
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
