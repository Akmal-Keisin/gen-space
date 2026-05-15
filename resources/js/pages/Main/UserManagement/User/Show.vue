<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { useTrans } from '@/composables/useTrans';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, Database, Pencil } from 'lucide-vue-next';

interface User {
    id: number;
    name: string;
    phone_number: string;
    category?: string;
    group_id: number | null;
    group?: {
        id: number;
        village_id: number;
        name: string;
        village?: {
            id: number;
            name: string;
        };
    };
}

interface UserCategory {
    value: string;
    label: string;
}

const props = defineProps<{
    user: User;
    userCategories: UserCategory[];
    can?: { edit?: boolean; data?: boolean };
}>();

const { __ } = useTrans();
</script>

<template>
    <AppLayout :title="__('user.show_title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="outline" size="icon" as-child>
                        <Link :href="route('master-data.users.index')">
                            <ArrowLeft class="h-4 w-4" />
                        </Link>
                    </Button>
                    <div>
                        <h1 class="text-2xl font-semibold">{{ __('user.show_title') }}</h1>
                        <p class="text-sm text-muted-foreground">{{ __('user.show_subtitle') }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Button v-if="props.can?.data" variant="outline" as-child>
                        <Link :href="route('master-data.users.data', user.id)">
                            <Database class="mr-2 h-4 w-4" />
                            {{ __('user.button_additional_data') }}
                        </Link>
                    </Button>
                    <Button v-if="props.can?.edit" as-child>
                        <Link :href="route('master-data.users.edit', user.id)">
                            <Pencil class="mr-2 h-4 w-4" />
                            {{ __('user.button_edit_basic_info') }}
                        </Link>
                    </Button>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>{{ __('user.basic_info_card') }}</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div>
                            <p class="text-sm text-muted-foreground">ID</p>
                            <p class="font-medium">{{ user.id }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">{{ __('user.label_name') }}</p>
                            <p class="font-medium">{{ user.name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">{{ __('user.label_phone') }}</p>
                            <p class="font-medium">{{ user.phone_number }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">{{ __('user.label_category') }}</p>
                            <p class="font-medium">
                                {{ userCategories.find((c) => c.value === user.category)?.label || __('user.no_category') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">{{ __('user.label_village') }}</p>
                            <p class="font-medium">{{ user.group?.village?.name || __('user.no_village') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">{{ __('user.label_group') }}</p>
                            <p class="font-medium">{{ user.group?.name || __('user.no_group') }}</p>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>{{ __('user.quick_actions_card') }}</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <Button variant="outline" class="w-full justify-start" as-child>
                            <Link :href="route('master-data.users.data', user.id)">
                                <Database class="mr-2 h-4 w-4" />
                                {{ __('user.button_manage_additional_data') }}
                            </Link>
                        </Button>
                        <Button variant="outline" class="w-full justify-start" as-child>
                            <Link :href="route('master-data.users.edit', user.id)">
                                <Pencil class="mr-2 h-4 w-4" />
                                {{ __('user.button_edit_basic_info') }}
                            </Link>
                        </Button>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
