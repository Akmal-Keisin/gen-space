<script setup lang="ts">
import InputError from '@/components/custom-ui/typography/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { computed, watch } from 'vue';

interface Regency {
    id: number;
    regency: string;
    type: string;
    province_id: number;
}

interface Province {
    id: number;
    province: string;
}

const props = defineProps<{
    provinces?: Province[];
    regencies?: Regency[];
}>();

const form = useForm({
    name: '',
    regency_id: '',
    province_id: '',
});

const filteredRegencies = computed(() => {
    if (!props.regencies) return [] as Regency[];
    if (!form.province_id) return props.regencies;
    const pid = Number(form.province_id);
    return props.regencies.filter((r) => r.province_id === pid);
});

watch(
    () => form.province_id,
    () => {
        // reset dependent selection when province changes
        form.regency_id = '' as any;
    },
);

function submit() {
    form.post(route('master-data.region.store'), {
        preserveScroll: true,
    });
}
</script>

<template>
    <AppLayout title="Create Region">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('master-data.region.index')">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">Create Region</h1>
                    <p class="text-sm text-muted-foreground">Add a new region</p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>Region Information</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-4">
                            <div class="grid gap-2">
                                <Label for="name">Region Name</Label>
                                <Input id="name" v-model="form.name" type="text" placeholder="Enter region name" :aria-invalid="!!form.errors.name" />
                                <InputError :message="form.errors.name" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="province_id">Province</Label>
                                <select
                                    id="province_id"
                                    v-model="form.province_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    :aria-invalid="!!form.errors.province_id"
                                >
                                    <option value="">Select province</option>
                                    <option v-for="p in provinces" :key="p.id" :value="p.id">{{ p.province }}</option>
                                </select>
                                <InputError :message="form.errors.province_id" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="regency_id">Regency</Label>
                                <select
                                    id="regency_id"
                                    v-model="form.regency_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    :aria-invalid="!!form.errors.regency_id"
                                >
                                    <option value="">Select regency</option>
                                    <option v-for="regency in filteredRegencies" :key="regency.id" :value="regency.id">
                                        {{ regency.type }} {{ regency.regency }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.regency_id" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <Button type="submit" :disabled="form.processing">Create Region</Button>
                            <Button variant="outline" type="button" as-child>
                                <Link :href="route('master-data.region.index')">Cancel</Link>
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
