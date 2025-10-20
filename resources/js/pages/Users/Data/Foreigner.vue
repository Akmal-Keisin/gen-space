<script setup lang="ts">
import InputError from '@/components/custom-ui/typography/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';

interface User {
    id: number;
    name: string;
    foreigner_data?: {
        province_id?: number | null;
        regency_id?: number | null;
        region_id?: number | null;
        village_id?: number | null;
        group_id?: number | null;
    } | null;
}

const props = defineProps<{
    user: User;
    provinces?: Array<{ id: number; province: string }>;
    regencies?: Array<{ id: number; regency: string; type?: string }>;
    regions?: Array<{ id: number; name: string }>;
    villages?: Array<{ id: number; name: string }>;
    groups?: Array<{ id: number; name: string }>;
}>();

const form = useForm({
    province_id: props.user.foreigner_data?.province_id ?? null,
    regency_id: props.user.foreigner_data?.regency_id ?? null,
    region_id: props.user.foreigner_data?.region_id ?? null,
    village_id: props.user.foreigner_data?.village_id ?? null,
    group_id: props.user.foreigner_data?.group_id ?? null,
});

function submit() {
    form.post(route('master-data.users.data.foreigner.upsert', props.user.id), { preserveScroll: true });
}
</script>

<template>
    <AppLayout title="Foreigner Data">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('master-data.users.data', user.id)">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">Foreigner Data</h1>
                    <p class="text-sm text-muted-foreground">Location assignment for {{ user.name }}</p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>Assign Location and Group</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="province_id">Province</Label>
                                <select
                                    id="province_id"
                                    v-model.number="form.province_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none aria-invalid:border-destructive aria-invalid:ring-destructive/20"
                                    :aria-invalid="!!form.errors.province_id"
                                >
                                    <option :value="null">Select province</option>
                                    <option v-for="p in provinces || []" :key="p.id" :value="p.id">{{ p.province }}</option>
                                </select>
                                <InputError :message="form.errors.province_id" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="regency_id">Regency</Label>
                                <select
                                    id="regency_id"
                                    v-model.number="form.regency_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none aria-invalid:border-destructive aria-invalid:ring-destructive/20"
                                    :aria-invalid="!!form.errors.regency_id"
                                >
                                    <option :value="null">Select regency</option>
                                    <option v-for="r in regencies || []" :key="r.id" :value="r.id">{{ r.regency }}</option>
                                </select>
                                <InputError :message="form.errors.regency_id" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="region_id">Region</Label>
                                <select
                                    id="region_id"
                                    v-model.number="form.region_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none aria-invalid:border-destructive aria-invalid:ring-destructive/20"
                                    :aria-invalid="!!form.errors.region_id"
                                >
                                    <option :value="null">Select region</option>
                                    <option v-for="r in regions || []" :key="r.id" :value="r.id">{{ r.name }}</option>
                                </select>
                                <InputError :message="form.errors.region_id" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="village_id">Village</Label>
                                <select
                                    id="village_id"
                                    v-model.number="form.village_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none aria-invalid:border-destructive aria-invalid:ring-destructive/20"
                                    :aria-invalid="!!form.errors.village_id"
                                >
                                    <option :value="null">Select village</option>
                                    <option v-for="v in villages || []" :key="v.id" :value="v.id">{{ v.name }}</option>
                                </select>
                                <InputError :message="form.errors.village_id" />
                            </div>

                            <div class="grid gap-2 md:col-span-2">
                                <Label for="group_id">Group</Label>
                                <select
                                    id="group_id"
                                    v-model.number="form.group_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none aria-invalid:border-destructive aria-invalid:ring-destructive/20"
                                    :aria-invalid="!!form.errors.group_id"
                                >
                                    <option :value="null">Select group</option>
                                    <option v-for="g in groups || []" :key="g.id" :value="g.id">{{ g.name }}</option>
                                </select>
                                <InputError :message="form.errors.group_id" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <Button type="submit" :disabled="form.processing"> Save Foreigner Data </Button>
                            <Button variant="outline" type="button" as-child>
                                <Link :href="route('master-data.users.data', user.id)">Cancel</Link>
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
