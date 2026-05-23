<script setup lang="ts">
import { SidebarGroup, SidebarGroupLabel, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { Link, usePage } from '@inertiajs/vue3';
import { type LucideIcon } from 'lucide-vue-next';

defineProps<{
    items: {
        title: string;
        url: string;
        icon?: LucideIcon;
        isActive?: boolean;
        items?: {
            title: string;
            url: string;
        }[];
    }[];
}>();

const page = usePage();
const isActive = (url: string) => page.url.startsWith(url);
</script>

<template>
    <SidebarGroup class="mt-1">
        <SidebarGroupLabel class="text-[10px] uppercase tracking-widest text-sidebar-foreground/40 px-3 mb-1">
            Keamanan
        </SidebarGroupLabel>
        <SidebarMenu class="gap-0.5">
            <SidebarMenuItem v-for="item in items" :key="item.title">
                <SidebarMenuButton
                    as-child
                    :class="[
                        'rounded-lg text-sm font-medium transition-all duration-150',
                        isActive(item.url)
                            ? 'bg-primary/12 text-primary font-semibold'
                            : 'text-sidebar-foreground/80 hover:bg-sidebar-accent hover:text-sidebar-accent-foreground',
                    ]"
                >
                    <Link :href="item.url" class="flex items-center gap-2.5">
                        <component
                            :is="item.icon"
                            v-if="item.icon"
                            :class="['size-4 shrink-0', isActive(item.url) ? 'text-primary' : '']"
                        />
                        <span>{{ item.title }}</span>
                        <span
                            v-if="isActive(item.url)"
                            class="ml-auto h-1.5 w-1.5 rounded-full bg-primary shrink-0"
                        />
                    </Link>
                </SidebarMenuButton>
            </SidebarMenuItem>
        </SidebarMenu>
    </SidebarGroup>
</template>
