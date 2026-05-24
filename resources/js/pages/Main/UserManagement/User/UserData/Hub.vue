<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { useTrans } from '@/composables/useTrans';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, Briefcase, Globe, GraduationCap, Heart, User } from 'lucide-vue-next';
import { computed } from 'vue';

interface User {
    id: number;
    name: string;
}

const props = defineProps<{
    user: User;
    can?: Record<string, boolean>;
    status?: Record<string, boolean>;
}>();

const { __ } = useTrans();

const subModules = computed(() => [
    {
        name: __('user_data.modules.bio.name'),
        description: __('user_data.modules.bio.desc'),
        route: 'master-data.users.data.bio.edit',
        icon: User,
        permission: 'bio',
    },
    {
        name: __('user_data.modules.foreigner.name'),
        description: __('user_data.modules.foreigner.desc'),
        route: 'master-data.users.data.foreigner.edit',
        icon: Globe,
        permission: 'foreigner',
    },
    {
        name: __('user_data.modules.elementary.name'),
        description: __('user_data.modules.elementary.desc'),
        route: 'master-data.users.data.education-elementary.edit',
        icon: GraduationCap,
        permission: 'education_elementary',
    },
    {
        name: __('user_data.modules.junior.name'),
        description: __('user_data.modules.junior.desc'),
        route: 'master-data.users.data.education-junior.edit',
        icon: GraduationCap,
        permission: 'education_junior',
    },
    {
        name: __('user_data.modules.senior.name'),
        description: __('user_data.modules.senior.desc'),
        route: 'master-data.users.data.education-senior.edit',
        icon: GraduationCap,
        permission: 'education_senior',
    },
    {
        name: __('user_data.modules.college.name'),
        description: __('user_data.modules.college.desc'),
        route: 'master-data.users.data.education-college.edit',
        icon: GraduationCap,
        permission: 'education_college',
    },
    {
        name: __('user_data.modules.job.name'),
        description: __('user_data.modules.job.desc'),
        route: 'master-data.users.data.job.edit',
        icon: Briefcase,
        permission: 'job',
    },
    {
        name: __('user_data.modules.marriage.name'),
        description: __('user_data.modules.marriage.desc'),
        route: 'master-data.users.data.marriage.edit',
        icon: Heart,
        permission: 'marriage',
    },
]);
</script>

<template>
    <AppLayout :title="__('user_data.title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('master-data.users.show', user.id)">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">{{ __('user_data.title') }}</h1>
                    <p class="text-sm text-muted-foreground">{{ __('user_data.subtitle', { name: user.name }) }}</p>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                <Card
                    v-for="module in subModules"
                    :key="module.route"
                    class="transition-all hover:shadow-md"
                    :class="props.can && !props.can[module.permission] ? 'pointer-events-none opacity-60' : ''"
                >
                    <CardHeader>
                        <div class="flex items-start justify-between">
                            <component :is="module.icon" class="h-8 w-8 text-muted-foreground" />
                        </div>
                        <CardTitle class="mt-4">{{ module.name }}</CardTitle>
                        <CardDescription>{{ module.description }}</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Button variant="outline" class="w-full" as-child :disabled="props.can && !props.can[module.permission]">
                            <Link :href="route(module.route, user.id)"> {{ __('user_data.button_manage') }} </Link>
                        </Button>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
