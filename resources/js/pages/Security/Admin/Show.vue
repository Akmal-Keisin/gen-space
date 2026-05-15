<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Admin } from '@/types/models/admin';
import { useTrans } from '@/composables/useTrans';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, Pencil, Shield, User } from 'lucide-vue-next';

const props = defineProps<{
    admin: Admin;
    can?: { edit?: boolean };
}>();

const { __ } = useTrans();

function formatDate(dateString: string) {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
}
</script>

<template>
    <AppLayout :title="__('admin.show_title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="outline" size="icon" as-child>
                        <Link :href="route('security.admins.index')">
                            <ArrowLeft class="h-4 w-4" />
                        </Link>
                    </Button>
                    <div>
                        <h1 class="text-2xl font-semibold">{{ __('admin.show_title') }}</h1>
                        <p class="text-sm text-muted-foreground">{{ __('admin.show_subtitle') }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Button v-if="props.can?.edit" as-child>
                        <Link :href="route('security.admins.edit', admin.id)">
                            <Pencil class="mr-2 h-4 w-4" />
                            {{ __('admin.edit_title') }}
                        </Link>
                    </Button>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <User class="h-5 w-5" />
                            {{ __('admin.information_card') }}
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div>
                            <p class="text-sm text-muted-foreground">Admin ID</p>
                            <p class="font-medium">{{ admin.id }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">{{ __('admin.label_name') }}</p>
                            <p class="font-medium">{{ admin.name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">Username</p>
                            <p class="font-mono text-sm font-medium">{{ admin.username }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">Created At</p>
                            <p class="font-medium">{{ formatDate(admin.created_at) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">Last Updated</p>
                            <p class="font-medium">{{ formatDate(admin.updated_at) }}</p>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Shield class="h-5 w-5" />
                            {{ __('admin.role_card') }}
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div>
                            <p class="mb-2 text-sm text-muted-foreground">{{ __('admin.label_roles') }}</p>
                            <div v-if="admin.roles_names.length > 0" class="flex flex-wrap gap-2">
                                <span
                                    v-for="role in admin.roles_names"
                                    :key="role"
                                    class="inline-flex items-center rounded-md bg-primary px-3 py-1 text-sm font-medium text-primary-foreground"
                                >
                                    {{ role }}
                                </span>
                            </div>
                            <p v-else class="text-sm text-muted-foreground">No roles assigned</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">{{ __('admin.label_manageable_type') }}</p>
                            <p class="font-medium">{{ admin.manageable_type }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">Assigned Domain</p>
                            <p class="font-medium">{{ admin.manageable?.name || 'N/A' }}</p>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
