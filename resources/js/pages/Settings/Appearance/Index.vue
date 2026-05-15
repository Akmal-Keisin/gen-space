<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

import HeadingSmall from '@/components/heading/HeadingSmall.vue';
import AppearanceTabs from '@/components/layouts/main/AppearanceTabs.vue';
import LanguageTabs from '@/components/layouts/main/LanguageTabs.vue';
import { useTrans } from '@/composables/useTrans';
import { type BreadcrumbItem } from '@/types';

import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';

const { __ } = useTrans();

const breadcrumbItems: BreadcrumbItem[] = [
    {
        title: __('common.settings.appearance.title'),
        href: '/settings/appearance',
    },
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head :title="__('common.settings.appearance.title')" />

        <SettingsLayout>
            <div class="space-y-6">
                <HeadingSmall 
                    :title="__('common.settings.appearance.title')" 
                    :description="__('common.settings.appearance.description')" 
                />
                
                <div class="space-y-4">
                    <div class="space-y-2">
                        <p class="text-sm font-medium">{{ __('common.settings.appearance.theme') }}</p>
                        <AppearanceTabs />
                    </div>

                    <div class="space-y-2">
                        <p class="text-sm font-medium">{{ __('common.settings.appearance.language') }}</p>
                        <LanguageTabs />
                    </div>
                </div>
            </div>
        </SettingsLayout>
    </AppLayout>
</template>
