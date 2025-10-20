<script setup lang="ts">
import InputError from '@/components/custom-ui/typography/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';

interface User {
    id: number;
    name: string;
    education_senior_high?: {
        name?: string | null;
        address?: string | null;
        is_smk?: boolean | null;
        smk_major?: string | null;
        year_entered?: number | null;
        status?: 'enrolled' | 'graduated' | 'dropped' | '' | null;
    } | null;
}

const props = defineProps<{ user: User }>();
const ed = props.user.education_senior_high || {};

const form = useForm({
    name: ed.name || '',
    address: ed.address || '',
    is_smk: !!ed.is_smk,
    smk_major: ed.smk_major || '',
    year_entered: ed.year_entered ?? '',
    status: (ed.status as any) || '',
});

function submit() {
    form.post(route('master-data.users.data.education-senior.upsert', props.user.id), { preserveScroll: true });
}
</script>

<template>
    <AppLayout title="Senior High Education">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('master-data.users.data', user.id)">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">Senior High Education</h1>
                    <p class="text-sm text-muted-foreground">School details for {{ user.name }}</p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>Senior High School</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="name">School Name</Label>
                                <Input id="name" v-model="form.name" type="text" placeholder="Enter school name" :aria-invalid="!!form.errors.name" />
                                <InputError :message="form.errors.name" />
                            </div>
                            <div class="grid gap-2">
                                <Label for="address">Address</Label>
                                <Input
                                    id="address"
                                    v-model="form.address"
                                    type="text"
                                    placeholder="Enter address"
                                    :aria-invalid="!!form.errors.address"
                                />
                                <InputError :message="form.errors.address" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="year_entered">Year Entered</Label>
                                <Input
                                    id="year_entered"
                                    v-model.number="form.year_entered"
                                    type="number"
                                    min="1950"
                                    :max="new Date().getFullYear() + 1"
                                    :aria-invalid="!!form.errors.year_entered"
                                />
                                <InputError :message="form.errors.year_entered" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="status">Status</Label>
                                <select
                                    id="status"
                                    v-model="form.status"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs"
                                    :aria-invalid="!!form.errors.status"
                                >
                                    <option value="">Select status</option>
                                    <option value="enrolled">Enrolled</option>
                                    <option value="graduated">Graduated</option>
                                    <option value="dropped">Dropped</option>
                                </select>
                                <InputError :message="form.errors.status" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="is_smk">Is SMK (Vocational)</Label>
                                <select
                                    id="is_smk"
                                    v-model="form.is_smk"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs"
                                >
                                    <option :value="false">No</option>
                                    <option :value="true">Yes</option>
                                </select>
                            </div>

                            <div class="grid gap-2" v-if="form.is_smk">
                                <Label for="smk_major">SMK Major</Label>
                                <Input
                                    id="smk_major"
                                    v-model="form.smk_major"
                                    type="text"
                                    placeholder="e.g., RPL, TKJ, etc."
                                    :aria-invalid="!!form.errors.smk_major"
                                />
                                <InputError :message="form.errors.smk_major" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <Button type="submit" :disabled="form.processing"> Save Senior High Education </Button>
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
