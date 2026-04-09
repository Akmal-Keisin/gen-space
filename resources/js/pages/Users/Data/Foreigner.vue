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
    foreigner_data?: {
        province?: string | null;
        regency?: string | null;
        region?: string | null;
        village?: string | null;
        group?: string | null;
    } | null;
}

const props = defineProps<{
    user: User;
}>();

console.log(props.user);

const form = useForm({
    province: props.user.foreigner_data?.province ?? null,
    regency: props.user.foreigner_data?.regency ?? null,
    region: props.user.foreigner_data?.region ?? null,
    village: props.user.foreigner_data?.village ?? null,
    group: props.user.foreigner_data?.group ?? null,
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
                                <Label for="province">Province</Label>
                                <Input
                                    id="province"
                                    v-model="form.province"
                                    type="text"
                                    placeholder="Enter province"
                                    :aria-invalid="!!form.errors.province"
                                />
                                <InputError :message="form.errors.province" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="regency">Regency</Label>
                                <Input
                                    id="regency"
                                    v-model="form.regency"
                                    type="text"
                                    placeholder="Enter regency"
                                    :aria-invalid="!!form.errors.regency"
                                />
                                <InputError :message="form.errors.regency" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="region">Region</Label>
                                <Input
                                    id="region"
                                    v-model="form.region"
                                    type="text"
                                    placeholder="Enter region"
                                    :aria-invalid="!!form.errors.region"
                                />
                                <InputError :message="form.errors.region" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="village">Village</Label>
                                <Input
                                    id="village"
                                    v-model="form.village"
                                    type="text"
                                    placeholder="Enter village"
                                    :aria-invalid="!!form.errors.village"
                                />
                                <InputError :message="form.errors.village" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="group">Group</Label>
                                <Input id="group" v-model="form.group" type="text" placeholder="Enter group" :aria-invalid="!!form.errors.group" />
                                <InputError :message="form.errors.group" />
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
