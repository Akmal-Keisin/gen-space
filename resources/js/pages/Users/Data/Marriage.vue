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
    marriage_data?: {
        status?: 'ready_to_marry' | 'not_ready' | 'open_to_guidance' | '' | null;
        candidate_criteria?: string | null;
        target_marriage_age?: number | null;
    } | null;
}

const props = defineProps<{ user: User }>();
const m = props.user.marriage_data || {};

const form = useForm({
    status: (m.status as any) || '',
    candidate_criteria: m.candidate_criteria || '',
    target_marriage_age: m.target_marriage_age ?? '',
});

function submit() {
    form.post(route('master-data.users.data.marriage.upsert', props.user.id), { preserveScroll: true });
}
</script>

<template>
    <AppLayout title="Marriage Data">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('master-data.users.data', user.id)">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">Marriage Data</h1>
                    <p class="text-sm text-muted-foreground">Marriage plans and preferences for {{ user.name }}</p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>Marriage Information</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="status">Status</Label>
                                <select
                                    id="status"
                                    v-model="form.status"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs"
                                    :aria-invalid="!!form.errors.status"
                                >
                                    <option value="">Select status</option>
                                    <option value="ready_to_marry">Ready to marry</option>
                                    <option value="not_ready">Not ready</option>
                                    <option value="open_to_guidance">Open to guidance</option>
                                </select>
                                <InputError :message="form.errors.status" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="target_marriage_age">Target Marriage Age</Label>
                                <Input
                                    id="target_marriage_age"
                                    v-model.number="form.target_marriage_age"
                                    type="number"
                                    min="15"
                                    max="80"
                                    :aria-invalid="!!form.errors.target_marriage_age"
                                />
                                <InputError :message="form.errors.target_marriage_age" />
                            </div>

                            <div class="grid gap-2 md:col-span-2">
                                <Label for="candidate_criteria">Candidate Criteria</Label>
                                <textarea
                                    id="candidate_criteria"
                                    v-model="form.candidate_criteria"
                                    rows="3"
                                    class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs transition-all placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none"
                                    placeholder="Describe preferred criteria"
                                    :aria-invalid="!!form.errors.candidate_criteria"
                                ></textarea>
                                <InputError :message="form.errors.candidate_criteria" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <Button type="submit" :disabled="form.processing"> Save Marriage Data </Button>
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
