<script setup lang="ts">
import InputError from '@/components/custom-ui/typography/InputError.vue';
import InputInfo from '@/components/custom-ui/typography/InputInfo.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { computed, watch } from 'vue';

interface Village {
    id: number;
    name: string;
}

interface Group {
    id: number;
    village_id: number;
    name: string;
}

interface UserCategory {
    value: string;
    label: string;
}

const props = defineProps<{
    villages: Village[];
    groups: Group[];
    userCategories: UserCategory[];
}>();

const form = useForm({
    name: '',
    phone_number: '',
    category: '',
    village_id: '',
    group_id: '',
    password: '',
    password_confirmation: '',
});

const filteredGroups = computed(() => {
    if (!props.groups) return [] as { id: number; name: string; village_id: number }[];
    if (!form.village_id) return props.groups;
    const villageId = Number(form.village_id);
    return props.groups.filter((v) => v.village_id === villageId);
});

watch(
    () => form.village_id,
    () => {
        if (!props.groups.find((v) => v.village_id === Number(form.village_id))) {
            form.group_id = '' as any;
        }
    },
);

function submit() {
    form.post(route('master-data.users.store'), {
        preserveScroll: true,
    });
}
</script>

<template>
    <AppLayout title="Create User">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('master-data.users.index')">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">Create User</h1>
                    <p class="text-sm text-muted-foreground">Add a new user</p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>User Information</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-4">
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
                                <Label for="phone_number">Phone Number <span class="text-destructive">*</span></Label>
                                <Input
                                    id="phone_number"
                                    v-model="form.phone_number"
                                    type="text"
                                    placeholder="Enter phone number"
                                    required
                                    :aria-invalid="!!form.errors.phone_number"
                                />
                                <InputError :message="form.errors.phone_number" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="category">User Category <span class="text-destructive">*</span></Label>
                                <select
                                    id="category"
                                    v-model="form.category"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    :aria-invalid="!!form.errors.category"
                                    required
                                >
                                    <option value="">Select user category</option>
                                    <option v-for="category in userCategories" :key="category.value" :value="category.value">
                                        {{ category.label }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.category" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="village_id">Village <span class="text-destructive">*</span></Label>
                                <select
                                    id="village_id"
                                    v-model="form.village_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    :aria-invalid="!!form.errors.village_id"
                                    required
                                >
                                    <option value="">Select village</option>
                                    <option v-for="village in villages" :key="village.id" :value="village.id">
                                        {{ village.name }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.village_id" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="group_id">Group <span class="text-destructive">*</span></Label>
                                <select
                                    id="group_id"
                                    v-model="form.group_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    :aria-invalid="!!form.errors.group_id"
                                    required
                                >
                                    <option value="">Select group</option>
                                    <option v-for="group in filteredGroups" :key="group.id" :value="group.id">
                                        {{ group.name }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.group_id" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="password">Password</Label>
                                <Input
                                    id="password"
                                    v-model="form.password"
                                    type="password"
                                    placeholder="Enter password (optional)"
                                    :aria-invalid="!!form.errors.password"
                                />
                                <InputInfo
                                    message="Leave blank to use default password (user's name in lowercase without space + last 4 digits of phone number)"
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
                                    :aria-invalid="!!form.errors.password_confirmation"
                                />
                                <InputError :message="form.errors.password_confirmation" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <Button type="submit" :disabled="form.processing">Create User</Button>
                            <Button variant="outline" type="button" as-child>
                                <Link :href="route('master-data.users.index')">Cancel</Link>
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
