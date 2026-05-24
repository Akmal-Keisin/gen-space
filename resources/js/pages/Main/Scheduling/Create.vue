<script setup lang="ts">
import InputError from '@/components/custom-ui/typography/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useTrans } from '@/composables/useTrans';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { computed, watch } from 'vue';

interface UserCategoryOption {
    label: string;
    value: string;
}

interface Region {
    id: number;
    name: string;
}

interface Village {
    id: number;
    name: string;
    region_id: number;
}

interface Group {
    id: number;
    name: string;
    village_id: number;
}

interface ManageableTypeOption {
    value: string;
    label: string;
}

const props = defineProps<{
    userCategories: UserCategoryOption[];
    regions: Region[];
    villages: Village[];
    groups: Group[];
    manageableTypes: ManageableTypeOption[];
}>();

const { __ } = useTrans();
const page = usePage();
const user = computed(() => (page.props.auth as any)?.user);

const initialManageableType = user.value?.manageable_type || '';
const initialRegionId = props.regions.length === 1 ? props.regions[0].id : '';
const initialVillageId = props.villages.length === 1 ? props.villages[0].id : '';
const initialGroupId = props.groups.length === 1 ? props.groups[0].id : '';

const urlParams = new URLSearchParams(typeof window !== 'undefined' ? window.location.search : '');
const initialDate = urlParams.get('date') || '';

const form = useForm({
    name: '',
    date: initialDate,
    clock_in: '',
    clock_out: '',
    user_categories: [] as string[],
    manageable_type: initialManageableType,
    region_id: initialRegionId as any,
    village_id: initialVillageId as any,
    group_id: initialGroupId as any,
});

const filteredManageableTypes = computed(() => {
    const userVal = user.value;
    if (!userVal) return [];
    if (!userVal.manageable_type) return props.manageableTypes;

    if (userVal.manageable_type === 'region') {
        return props.manageableTypes.filter((t) => ['region', 'village', 'group'].includes(t.value));
    }
    if (userVal.manageable_type === 'village') {
        return props.manageableTypes.filter((t) => ['village', 'group'].includes(t.value));
    }
    if (userVal.manageable_type === 'group') {
        return props.manageableTypes.filter((t) => ['group'].includes(t.value));
    }
    return [];
});

function submit() {
    console.log(form);
    form.post(route('scheduling.store'), {
        preserveScroll: true,
    });
}

function toggleCategory(value: string) {
    const index = form.user_categories.indexOf(value);
    if (index > -1) {
        form.user_categories.splice(index, 1);
    } else {
        form.user_categories.push(value);
    }
}

const filteredVillages = computed(() => {
    if (!props.villages) return [];
    if (!form.region_id) return props.villages;
    return props.villages.filter((v) => v.region_id === Number(form.region_id));
});

const filteredGroups = computed(() => {
    if (!props.groups) return [];
    if (!form.village_id) return props.groups;
    return props.groups.filter((v) => v.village_id === Number(form.village_id));
});

watch(
    () => form.manageable_type,
    () => {
        form.region_id = '';
        form.village_id = '';
        form.group_id = '';
    },
);

watch(
    () => form.region_id,
    () => {
        form.village_id = '';
        form.group_id = '';
    },
);

watch(
    () => form.village_id,
    () => {
        form.group_id = '';
    },
);
</script>

<template>
    <AppLayout :title="__('scheduling.create_title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('scheduling.index')">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">{{ __('scheduling.create_title') }}</h1>
                    <p class="text-sm text-muted-foreground">{{ __('scheduling.create_subtitle') }}</p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>{{ __('scheduling.information_card') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-6 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="name">{{ __('scheduling.label_name') }}</Label>
                                <Input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    :placeholder="__('scheduling.placeholder_name')"
                                    :aria-invalid="!!form.errors.name"
                                />
                                <InputError :message="form.errors.name" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="date">{{ __('scheduling.label_date') }}</Label>
                                <Input id="date" v-model="form.date" type="date" :aria-invalid="!!form.errors.date" />
                                <InputError :message="form.errors.date" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="clock_in">{{ __('scheduling.label_clock_in') }}</Label>
                                <Input id="clock_in" v-model="form.clock_in" type="time" :aria-invalid="!!form.errors.clock_in" />
                                <InputError :message="form.errors.clock_in" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="clock_out">{{ __('scheduling.label_clock_out') }}</Label>
                                <Input id="clock_out" v-model="form.clock_out" type="time" :aria-invalid="!!form.errors.clock_out" />
                                <InputError :message="form.errors.clock_out" />
                            </div>
                        </div>

                        <div class="grid gap-2">
                            <Label>{{ __('scheduling.label_user_categories') }}</Label>
                            <div class="grid grid-cols-2 gap-4 md:grid-cols-3">
                                <div v-for="category in props.userCategories" :key="category.value" class="flex items-center space-x-2">
                                    <Checkbox
                                        :id="category.value"
                                        :checked="form.user_categories.includes(category.value)"
                                        @update:model-value="toggleCategory(category.value)"
                                    />
                                    <Label :for="category.value" class="cursor-pointer text-sm font-normal">
                                        {{ category.label }}
                                    </Label>
                                </div>
                            </div>
                            <InputError :message="form.errors.user_categories" />
                        </div>

                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="manageable_type"
                                    >Scope <span v-if="!!$page.props.auth.user?.manageable_type" class="text-destructive">*</span></Label
                                >
                                <select
                                    id="manageable_type"
                                    v-model="form.manageable_type"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    :required="!!$page.props.auth.user?.manageable_type"
                                    :aria-invalid="!!form.errors.manageable_type"
                                >
                                    <option v-if="!$page.props.auth.user?.manageable_type" value="">Global (No Scope)</option>
                                    <option v-for="type in filteredManageableTypes" :key="type.value" :value="type.value">
                                        {{ type.label }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.manageable_type" />
                            </div>

                            <div class="grid gap-2" v-if="form.manageable_type === 'region'">
                                <Label for="region_id">Region <span class="text-destructive">*</span></Label>
                                <select
                                    id="region_id"
                                    v-model="form.region_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    required
                                    :aria-invalid="!!form.errors.region_id"
                                >
                                    <option value="">Select Region</option>
                                    <option v-for="region in regions" :key="region.id" :value="region.id">
                                        {{ region.name }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.region_id" />
                            </div>

                            <div class="grid gap-2" v-if="form.manageable_type === 'village' || form.manageable_type === 'group'">
                                <Label for="region_id">Region <span class="text-destructive">*</span></Label>
                                <select
                                    id="region_id"
                                    v-model="form.region_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    required
                                    :aria-invalid="!!form.errors.region_id"
                                >
                                    <option value="">Select Region</option>
                                    <option v-for="region in regions" :key="region.id" :value="region.id">
                                        {{ region.name }}
                                    </option>
                                </select>
                            </div>

                            <div class="grid gap-2" v-if="(form.manageable_type === 'village' || form.manageable_type === 'group') && form.region_id">
                                <Label for="village_id">Village <span class="text-destructive">*</span></Label>
                                <select
                                    id="village_id"
                                    v-model="form.village_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    required
                                    :aria-invalid="!!form.errors.village_id"
                                >
                                    <option value="">Select Village</option>
                                    <option v-for="village in filteredVillages" :key="village.id" :value="village.id">
                                        {{ village.name }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.village_id" />
                            </div>

                            <div class="grid gap-2" v-if="form.manageable_type === 'group' && form.village_id">
                                <Label for="group_id">Group <span class="text-destructive">*</span></Label>
                                <select
                                    id="group_id"
                                    v-model="form.group_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    required
                                    :aria-invalid="!!form.errors.group_id"
                                >
                                    <option value="">Select Group</option>
                                    <option v-for="group in filteredGroups" :key="group.id" :value="group.id">
                                        {{ group.name }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.group_id" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <Button type="submit" :disabled="form.processing">{{ __('scheduling.button_create') }}</Button>
                            <Button variant="outline" type="button" as-child>
                                <Link :href="route('scheduling.index')">{{ __('scheduling.button_cancel') }}</Link>
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
