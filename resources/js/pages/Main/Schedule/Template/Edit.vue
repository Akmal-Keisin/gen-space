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

interface ManageableType {
    value: string;
    label: string;
}

interface Template {
    id: number;
    name: string;
    clock_in: string;
    clock_out: string;
    manageable_type: string | null;
}

interface Props {
    template: {
        data: Template;
    };
    scoping: {
        region_id: number | null;
        village_id: number | null;
        group_id: number | null;
    };
    regions: Region[];
    villages: Village[];
    groups: Group[];
    manageable_types: ManageableType[];
}

const props = defineProps<Props>();
const { __ } = useTrans();

const form = useForm({
    name: props.template.data.name,
    clock_in: props.template.data.clock_in,
    clock_out: props.template.data.clock_out,
    manageable_type: props.template.data.manageable_type || '',
    region_id: props.scoping.region_id || '',
    village_id: props.scoping.village_id || '',
    group_id: props.scoping.group_id || '',
});

const filteredVillages = computed(() => {
    if (!form.region_id) return props.villages;
    const regionId = Number(form.region_id);
    return props.villages.filter((v) => v.region_id === regionId);
});

const filteredGroups = computed(() => {
    if (!form.village_id) return props.groups;
    const villageId = Number(form.village_id);
    return props.groups.filter((v) => v.village_id === villageId);
});

watch(
    () => form.manageable_type,
    (newValue, oldValue) => {
        if (oldValue !== undefined) {
            form.region_id = '' as any;
            form.village_id = '' as any;
            form.group_id = '' as any;
        }
    },
);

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
        if (form.village_id && !filteredGroups.value.find((v) => v.id === Number(form.group_id))) {
            form.group_id = '' as any;
        }
    },
);

function submit() {
    form.put(route('schedule.templates.update', props.template.data.id), {
        preserveScroll: true,
    });
}
</script>

<template>
    <AppLayout title="Edit Schedule Template">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('schedule.templates.index')">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">Edit Schedule Template</h1>
                    <p class="text-sm text-muted-foreground">Modify the schedule template details and scope.</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <Card>
                    <CardHeader>
                        <CardTitle>Template Information</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="name">Name <span class="text-destructive">*</span></Label>
                                <Input id="name" v-model="form.name" type="text" placeholder="Morning Shift" required :aria-invalid="!!form.errors.name" />
                                <InputError :message="form.errors.name" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="clock_in">Clock In <span class="text-destructive">*</span></Label>
                                <Input id="clock_in" v-model="form.clock_in" type="time" required :aria-invalid="!!form.errors.clock_in" />
                                <InputError :message="form.errors.clock_in" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="clock_out">Clock Out <span class="text-destructive">*</span></Label>
                                <Input id="clock_out" v-model="form.clock_out" type="time" required :aria-invalid="!!form.errors.clock_out" />
                                <InputError :message="form.errors.clock_out" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="manageable_type">Scope Type</Label>
                                <select
                                    id="manageable_type"
                                    v-model="form.manageable_type"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    :aria-invalid="!!form.errors.manageable_type"
                                >
                                    <option value="">Global (All Regions)</option>
                                    <option v-for="manageable_type in manageable_types" :key="manageable_type.value" :value="manageable_type.value">
                                        {{ manageable_type.label }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.manageable_type" />
                            </div>

                            <div class="grid gap-2" v-if="form.manageable_type">
                                <Label for="region_id">Region <span class="text-destructive">*</span></Label>
                                <select
                                    id="region_id"
                                    v-model="form.region_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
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

                            <div class="grid gap-2" v-if="form.manageable_type == 'village' || form.manageable_type == 'group'">
                                <Label for="village_id">Village <span class="text-destructive">*</span></Label>
                                <select
                                    id="village_id"
                                    v-model="form.village_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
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

                            <div class="grid gap-2" v-if="form.manageable_type == 'group'">
                                <Label for="group_id">Group <span class="text-destructive">*</span></Label>
                                <select
                                    id="group_id"
                                    v-model="form.group_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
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
                    </CardContent>
                </Card>

                <div class="flex items-center gap-4">
                    <Button type="submit" :disabled="form.processing">Update Template</Button>
                    <Button variant="outline" type="button" as-child>
                        <Link :href="route('schedule.templates.index')">Cancel</Link>
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
