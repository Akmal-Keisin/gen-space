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

const { __ } = useTrans();
const form = useForm({
    name: props.group.name,
    village_id: props.group.village_id,
});

function submit() {
    form.put(route('master-data.group.update', props.group.id), {
        preserveScroll: true,
    });
}
</script>

<template>
    <AppLayout :title="__('group.edit_title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('master-data.group.index')">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">{{ __('group.edit_title') }}</h1>
                    <p class="text-sm text-muted-foreground">{{ __('group.edit_subtitle') }}</p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>{{ __('group.information_card') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-4">
                            <div class="grid gap-2">
                                <Label for="name">{{ __('group.label_name') }}</Label>
                                <Input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    :placeholder="__('group.placeholder_name')"
                                    :aria-invalid="!!form.errors.name"
                                />
                                <InputError :message="form.errors.name" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="village_id">{{ __('group.label_village') }}</Label>
                                <select
                                    id="village_id"
                                    v-model="form.village_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    :aria-invalid="!!form.errors.village_id"
                                >
                                    <option value="">{{ __('group.placeholder_village') }}</option>
                                    <option v-for="village in villages" :key="village.id" :value="village.id">
                                        {{ village.name }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.village_id" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <Button type="submit" :disabled="form.processing">{{ __('group.button_update') }}</Button>
                            <Button variant="outline" type="button" as-child>
                                <Link :href="route('master-data.group.index')">{{ __('group.button_cancel') }}</Link>
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
