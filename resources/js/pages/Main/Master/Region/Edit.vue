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

interface Region {
    id: number;
    name: string;
}

const props = defineProps<{
    region: Region;
}>();

const { __ } = useTrans();

const form = useForm({
    name: props.region.name,
});

function submit() {
    form.put(route('master-data.region.update', props.region.id), {
        preserveScroll: true,
    });
}
</script>

<template>
    <AppLayout :title="__('region.edit_title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('master-data.region.index')">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">{{ __('region.edit_title') }}</h1>
                    <p class="text-sm text-muted-foreground">{{ __('region.edit_subtitle') }}</p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>{{ __('region.information_card') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-4">
                            <div class="grid gap-2">
                                <Label for="name">{{ __('region.label_name') }}</Label>
                                <Input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    :placeholder="__('region.placeholder_name')"
                                    :aria-invalid="!!form.errors.name"
                                />
                                <InputError :message="form.errors.name" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <Button type="submit" :disabled="form.processing">{{ __('region.button_update') }}</Button>
                            <Button variant="outline" type="button" as-child>
                                <Link :href="route('master-data.region.index')">{{ __('region.button_cancel') }}</Link>
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
