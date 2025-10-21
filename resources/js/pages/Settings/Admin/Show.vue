<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, Pencil, Shield, User } from 'lucide-vue-next';

interface Role {
    id: number;
    name: string;
}

interface Admin {
    data: {
        id: number;
        name: string;
        username: string;
        roles: Role[];
        roles_names: string[];
        created_at: string;
        updated_at: string;
    };
}

const props = defineProps<{
    admin: Admin;
    can?: { edit?: boolean };
}>();

function formatDate(dateString: string) {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}
</script>

<template>
    <AppLayout title="Admin Details">
        <div class="space-y-6 p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="outline" size="icon" as-child>
                        <Link :href="route('settings.admins.index')">
                            <ArrowLeft class="h-4 w-4" />
                        </Link>
                    </Button>
                    <div>
                        <h1 class="text-2xl font-semibold">Admin Details</h1>
                        <p class="text-sm text-muted-foreground">View administrator information</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Button v-if="props.can?.edit" as-child>
                        <Link :href="route('settings.admins.edit', admin.data.id)">
                            <Pencil class="mr-2 h-4 w-4" />
                            Edit Admin
                        </Link>
                    </Button>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <User class="h-5 w-5" />
                            Basic Information
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div>
                            <p class="text-sm text-muted-foreground">Admin ID</p>
                            <p class="font-medium">{{ admin.data.id }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">Full Name</p>
                            <p class="font-medium">{{ admin.data.name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">Username</p>
                            <p class="font-medium font-mono text-sm">{{ admin.data.username }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">Created At</p>
                            <p class="font-medium">{{ formatDate(admin.data.created_at) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">Last Updated</p>
                            <p class="font-medium">{{ formatDate(admin.data.updated_at) }}</p>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Shield class="h-5 w-5" />
                            Roles & Permissions
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div>
                            <p class="text-sm text-muted-foreground mb-2">Assigned Roles</p>
                            <div v-if="admin.data.roles_names.length > 0" class="flex flex-wrap gap-2">
                                <span
                                    v-for="role in admin.data.roles_names"
                                    :key="role"
                                    class="inline-flex items-center rounded-md bg-primary px-3 py-1 text-sm font-medium text-primary-foreground"
                                >
                                    {{ role }}
                                </span>
                            </div>
                            <p v-else class="text-sm text-muted-foreground">No roles assigned</p>
                        </div>
                        <div class="pt-4">
                            <p class="text-xs text-muted-foreground">
                                Roles determine what actions this administrator can perform in the system.
                            </p>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>Quick Actions</CardTitle>
                </CardHeader>
                <CardContent class="space-y-3">
                    <Button v-if="props.can?.edit" variant="outline" class="w-full justify-start" as-child>
                        <Link :href="route('settings.admins.edit', admin.data.id)">
                            <Pencil class="mr-2 h-4 w-4" />
                            Edit Administrator Information
                        </Link>
                    </Button>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
