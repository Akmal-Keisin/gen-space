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
    job_data?: {
        employment_status?: 'working' | 'open_to_work' | 'not_working' | '' | null;
        employment_type?: 'full_time' | 'freelance' | 'part_time' | 'contract' | 'volunteer' | 'internship' | '' | null;
        job_title?: string | null;
        address?: string | null;
    } | null;
}

const props = defineProps<{ user: User }>();
const job = props.user.job_data || {};

const form = useForm({
    employment_status: (job.employment_status as any) || '',
    employment_type: (job.employment_type as any) || '',
    job_title: job.job_title || '',
    address: job.address || '',
});

function submit() {
    form.post(route('master-data.users.data.job.upsert', props.user.id), { preserveScroll: true });
}
</script>

<template>
    <AppLayout title="Job Data">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('master-data.users.data', user.id)">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">Job Data</h1>
                    <p class="text-sm text-muted-foreground">Employment details for {{ user.name }}</p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>Employment</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="employment_status">Employment Status</Label>
                                <select
                                    id="employment_status"
                                    v-model="form.employment_status"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs"
                                >
                                    <option value="">Select status</option>
                                    <option value="working">Working</option>
                                    <option value="open_to_work">Open to work</option>
                                    <option value="not_working">Not working</option>
                                </select>
                                <InputError :message="form.errors.employment_status" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="employment_type">Employment Type</Label>
                                <select
                                    id="employment_type"
                                    v-model="form.employment_type"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs"
                                >
                                    <option value="">Select type</option>
                                    <option value="full_time">Full time</option>
                                    <option value="freelance">Freelance</option>
                                    <option value="part_time">Part time</option>
                                    <option value="contract">Contract</option>
                                    <option value="volunteer">Volunteer</option>
                                    <option value="internship">Internship</option>
                                </select>
                                <InputError :message="form.errors.employment_type" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="job_title">Job Title</Label>
                                <Input
                                    id="job_title"
                                    v-model="form.job_title"
                                    type="text"
                                    placeholder="e.g., Software Engineer"
                                    :aria-invalid="!!form.errors.job_title"
                                />
                                <InputError :message="form.errors.job_title" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="address">Work Address</Label>
                                <Input
                                    id="address"
                                    v-model="form.address"
                                    type="text"
                                    placeholder="Enter work address"
                                    :aria-invalid="!!form.errors.address"
                                />
                                <InputError :message="form.errors.address" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <Button type="submit" :disabled="form.processing"> Save Job Data </Button>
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
