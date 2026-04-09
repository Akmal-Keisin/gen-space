<script setup lang="ts">
import InputError from '@/components/custom-ui/typography/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';

interface Group {
    id: number;
    name: string;
    village_id: number;
    village?: {
        id: number;
        name: string;
    };
}

const props = defineProps<{
    group: Group;
    villages?: { id: number; name: string }[];
}>();

const form = useForm({
    name: props.group.data.name,
    village_id: props.group.data.village_id,
});

function submit() {
    form.put(route('master-data.group.update', props.group.data.id), {
        preserveScroll: true,
    });
}
</script>

<template>
    <AppLayout title="Edit Group">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('master-data.group.index')">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">Edit Group</h1>
                    <p class="text-sm text-muted-foreground">Update group information</p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>Group Information</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-4">
                            <div class="grid gap-2">
                                <Label for="name">Group Name</Label>
                                <Input id="name" v-model="form.name" type="text" placeholder="Enter group name" :aria-invalid="!!form.errors.name" />
                                <InputError :message="form.errors.name" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="village_id">Village</Label>
                                <select
                                    id="village_id"
                                    v-model="form.village_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    :aria-invalid="!!form.errors.village_id"
                                >
                                    <option value="">Select village</option>
                                    <option v-for="village in villages" :key="village.id" :value="village.id">
                                        {{ village.name }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.village_id" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <Button type="submit" :disabled="form.processing">Update Group</Button>
                            <Button variant="outline" type="button" as-child>
                                <Link :href="route('master-data.group.index')">Cancel</Link>
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
