<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, Briefcase, Globe, GraduationCap, Heart, User } from 'lucide-vue-next';

interface User {
    id: number;
    name: string;
}

const props = defineProps<{
    user: User;
    can?: Record<string, boolean>;
    status?: Record<string, boolean>;
}>();

const subModules = [
    {
        name: 'Bio Data',
        description: 'Personal biographical information',
        route: 'master-data.users.data.bio.edit',
        icon: User,
        permission: 'bio',
    },
    {
        name: 'Foreigner Data',
        description: 'Foreign national information',
        route: 'master-data.users.data.foreigner.edit',
        icon: Globe,
        permission: 'foreigner',
    },
    {
        name: 'Elementary Education',
        description: 'Elementary school education details',
        route: 'master-data.users.data.education-elementary.edit',
        icon: GraduationCap,
        permission: 'education_elementary',
    },
    {
        name: 'Junior High Education',
        description: 'Junior high school education details',
        route: 'master-data.users.data.education-junior.edit',
        icon: GraduationCap,
        permission: 'education_junior',
    },
    {
        name: 'Senior High Education',
        description: 'Senior high school education details',
        route: 'master-data.users.data.education-senior.edit',
        icon: GraduationCap,
        permission: 'education_senior',
    },
    {
        name: 'College Education',
        description: 'College and university education details',
        route: 'master-data.users.data.education-college.edit',
        icon: GraduationCap,
        permission: 'education_college',
    },
    {
        name: 'Job Data',
        description: 'Employment and occupation information',
        route: 'master-data.users.data.job.edit',
        icon: Briefcase,
        permission: 'job',
    },
    {
        name: 'Marriage Data',
        description: 'Marital status and spouse information',
        route: 'master-data.users.data.marriage.edit',
        icon: Heart,
        permission: 'marriage',
    },
];
</script>

<template>
    <AppLayout title="User Data">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('master-data.users.show', user.id)">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">Additional Data</h1>
                    <p class="text-sm text-muted-foreground">Manage additional data for {{ user.name }}</p>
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
                            <Link :href="route(module.route, user.id)"> Manage </Link>
                        </Button>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
