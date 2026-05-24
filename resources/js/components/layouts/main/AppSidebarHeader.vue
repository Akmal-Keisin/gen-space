<script setup lang="ts">
import { SidebarTrigger } from '@/components/ui/sidebar';
import Breadcrumbs from '@/components/utility/Breadcrumbs.vue';
import type { BreadcrumbItemType } from '@/types';

withDefaults(
    defineProps<{
        breadcrumbs?: BreadcrumbItemType[];
    }>(),
    {
        breadcrumbs: () => [],
    },
);
</script>

<template>
    <header
        class="flex h-14 shrink-0 items-center gap-3 border-b border-sidebar-border/60 bg-background/80 px-4 backdrop-blur-sm transition-[width,height] ease-linear group-has-data-[collapsible=icon]/sidebar-wrapper:h-12"
    >
        <!-- Sidebar toggle trigger — styled to match theme -->
        <SidebarTrigger class="-ml-1 rounded-lg text-muted-foreground transition-colors duration-200 hover:bg-primary/8 hover:text-primary" />

        <!-- Separator dot -->
        <div v-if="breadcrumbs && breadcrumbs.length > 0" class="h-4 w-px bg-border/70" />

        <!-- Breadcrumbs -->
        <template v-if="breadcrumbs && breadcrumbs.length > 0">
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
        </template>
    </header>
</template>
