<script setup lang="ts">
import InputError from '@/components/custom-ui/typography/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useTrans } from '@/composables/useTrans';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { computed, watch } from 'vue';

interface User {
    id: number;
    name: string;
    phone_number: string;
    category?: string;
    group_id: number | null;
    group: {
        id: number;
        name: string;
        village_id: number;
        village?: {
            id: number;
            region_id: number;
        };
    };
}

interface Region {
    id: number;
    name: string;
}

interface Village {
    id: number;
    region_id: number;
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
    user: User;
    userCategories: UserCategory[];
    regions: Region[];
    villages: Village[];
    groups: Group[];
}>();

const { __ } = useTrans();
const form = useForm({
    name: props.user.name,
    phone_number: props.user.phone_number,
    category: props.user?.category || '',
    region_id: props.villages.find((v) => v.id === props.user.group?.village_id)?.region_id || '',
    village_id: props.user.group?.village_id || '',
    group_id: props.user.group_id || '',
    password: '',
    password_confirmation: '',
});

const filteredVillages = computed(() => {
    if (!form.region_id) return props.villages;
    const regionId = Number(form.region_id);
    return props.villages.filter((v) => v.region_id === regionId);
});

const filteredGroups = computed(() => {
    if (!props.groups) return [] as { id: number; name: string; village_id: number }[];
    if (!form.village_id) return props.groups;
    const villageId = Number(form.village_id);
    return props.groups.filter((v) => v.village_id === villageId);
});

watch(
    () => form.region_id,
    () => {
        if (form.region_id && !filteredVillages.value.find((v) => v.id === Number(form.village_id))) {
            form.village_id = '' as any;
        }
    },
);

watch(
    () => form.village_id,
    () => {
        if (form.village_id && !filteredGroups.value.find((v) => v.village_id === Number(form.village_id))) {
            form.group_id = '' as any;
        }
    },
);

function submit() {
    form.put(route('master-data.users.update', props.user.id), {
        preserveScroll: true,
    });
}
</script>

<template>
    <AppLayout :title="__('user.edit_title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('master-data.users.index')">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">{{ __('user.edit_title') }}</h1>
                    <p class="text-sm text-muted-foreground">{{ __('user.edit_subtitle') }}</p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>{{ __('user.information_card') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="name">{{ __('user.label_name') }}</Label>
                                <Input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    :placeholder="__('user.placeholder_name')"
                                    :aria-invalid="!!form.errors.name"
                                />
                                <InputError :message="form.errors.name" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="phone_number">{{ __('user.label_phone') }}</Label>
                                <Input
                                    id="phone_number"
                                    v-model="form.phone_number"
                                    type="text"
                                    :placeholder="__('user.placeholder_phone')"
                                    :aria-invalid="!!form.errors.phone_number"
                                />
                                <InputError :message="form.errors.phone_number" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="category">{{ __('user.label_category') }} <span class="text-destructive">*</span></Label>
                                <select
                                    id="category"
                                    v-model="form.category"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    :aria-invalid="!!form.errors.category"
                                    required
                                >
                                    <option value="">{{ __('user.placeholder_category') }}</option>
                                    <option v-for="category in userCategories" :key="category.value" :value="category.value">
                                        {{ category.label }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.category" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="region_id">{{ __('user.label_region') }} <span class="text-destructive">*</span></Label>
                                <select
                                    id="region_id"
                                    v-model="form.region_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    :aria-invalid="!!form.errors.region_id"
                                    required
                                >
                                    <option value="">{{ __('user.placeholder_region') }}</option>
                                    <option v-for="region in regions" :key="region.id" :value="region.id">
                                        {{ region.name }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.region_id" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="village_id">{{ __('user.label_village') }} <span class="text-destructive">*</span></Label>
                                <select
                                    id="village_id"
                                    v-model="form.village_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    :aria-invalid="!!form.errors.village_id"
                                    required
                                >
                                    <option value="">{{ __('user.placeholder_village') }}</option>
                                    <option v-for="village in filteredVillages" :key="village.id" :value="village.id">
                                        {{ village.name }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.village_id" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="group_id">{{ __('user.label_group') }}</Label>
                                <select
                                    id="group_id"
                                    v-model="form.group_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    :aria-invalid="!!form.errors.group_id"
                                >
                                    <option value="">{{ __('user.placeholder_group') }}</option>
                                    <option v-for="group in filteredGroups" :key="group.id" :value="group.id">
                                        {{ group.name }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.group_id" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="password">{{ __('user.label_new_password') }}</Label>
                                <Input
                                    id="password"
                                    v-model="form.password"
                                    type="password"
                                    :placeholder="__('user.placeholder_new_password')"
                                    :aria-invalid="!!form.errors.password"
                                />
                                <InputError :message="form.errors.password" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="password_confirmation">{{ __('user.label_new_password_confirmation') }}</Label>
                                <Input
                                    id="password_confirmation"
                                    v-model="form.password_confirmation"
                                    type="password"
                                    :placeholder="__('user.placeholder_new_password_confirmation')"
                                    :aria-invalid="!!form.errors.password_confirmation"
                                />
                                <InputError :message="form.errors.password_confirmation" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <Button type="submit" :disabled="form.processing">{{ __('user.button_update') }}</Button>
                            <Button variant="outline" type="button" as-child>
                                <Link :href="route('master-data.users.index')">{{ __('user.button_cancel') }}</Link>
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
