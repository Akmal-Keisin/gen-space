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
    education_junior_high?: {
        name?: string | null;
        address?: string | null;
        year_entered?: number | null;
    } | null;
}

const props = defineProps<{ user: User }>();
const ed = props.user.education_junior_high || {};

const form = useForm({
    name: ed.name || '',
    address: ed.address || '',
    year_entered: ed.year_entered ?? '',
});

function submit() {
    form.post(route('master-data.users.data.education-junior.upsert', props.user.id), { preserveScroll: true });
}
</script>

<template>
    <AppLayout title="Junior High Education">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('master-data.users.data', user.id)">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">Junior High Education</h1>
                    <p class="text-sm text-muted-foreground">School details for {{ user.name }}</p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>Junior High School</CardTitle>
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
                        </div>

                        <div class="flex items-center gap-4">
                            <Button type="submit" :disabled="form.processing"> Save Junior High Education </Button>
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
