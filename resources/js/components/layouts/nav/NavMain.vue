<script setup lang="ts">
import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/components/ui/collapsible';
import {
    SidebarGroup,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarMenuSub,
    SidebarMenuSubButton,
    SidebarMenuSubItem,
} from '@/components/ui/sidebar';
import { Link, usePage } from '@inertiajs/vue3';
import { ChevronRight, type LucideIcon } from 'lucide-vue-next';
import { computed } from 'vue';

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

// Returns true if the given URL matches the current page URL (prefix match for nested routes)
const isActive = (url: string) => {
    if (url === '#') return false;
    return page.url.startsWith(url);
};
</script>

<template>
    <SidebarGroup>
        <SidebarGroupLabel class="text-[10px] uppercase tracking-widest text-sidebar-foreground/40 px-3 mb-1">
            Menu Utama
        </SidebarGroupLabel>
        <SidebarMenu class="gap-0.5">
            <Collapsible
                v-for="item in items"
                :key="item.title"
                as-child
                :default-open="item.isActive"
                class="group/collapsible"
            >
                <!-- ── Item with children (collapsible) ── -->
                <SidebarMenuItem v-if="item.items">
                    <CollapsibleTrigger as-child>
                        <SidebarMenuButton
                            :tooltip="item.title"
                            class="group/btn rounded-lg text-sm font-medium text-sidebar-foreground/80 transition-all duration-150 hover:bg-sidebar-accent hover:text-sidebar-accent-foreground"
                        >
                            <component
                                :is="item.icon"
                                v-if="item.icon"
                                class="size-4 shrink-0 transition-colors duration-150 group-hover/btn:text-primary"
                            />
                            <span>{{ item.title }}</span>
                            <ChevronRight
                                class="ml-auto size-3.5 shrink-0 text-sidebar-foreground/40 transition-transform duration-200 group-data-[state=open]/collapsible:rotate-90"
                            />
                        </SidebarMenuButton>
                    </CollapsibleTrigger>
                    <CollapsibleContent>
                        <SidebarMenuSub class="ml-3 border-l border-sidebar-border/50 pl-3 gap-0.5">
                            <SidebarMenuSubItem v-for="subItem in item.items" :key="subItem.title">
                                <SidebarMenuSubButton
                                    as-child
                                    :class="[
                                        'rounded-md px-2.5 py-1.5 text-[13px] transition-all duration-150',
                                        isActive(subItem.url)
                                            ? 'bg-primary/12 text-primary font-semibold'
                                            : 'text-sidebar-foreground/65 hover:text-sidebar-foreground hover:bg-sidebar-accent/60',
                                    ]"
                                >
                                    <Link :href="subItem.url" class="flex items-center gap-2">
                                        <!-- Active indicator dot -->
                                        <span
                                            v-if="isActive(subItem.url)"
                                            class="h-1.5 w-1.5 rounded-full bg-primary shrink-0"
                                        />
                                        <span>{{ subItem.title }}</span>
                                    </Link>
                                </SidebarMenuSubButton>
                            </SidebarMenuSubItem>
                        </SidebarMenuSub>
                    </CollapsibleContent>
                </SidebarMenuItem>

                <!-- ── Flat item (no children) ── -->
                <SidebarMenuItem v-else>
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
                            <!-- Active left-bar indicator -->
                            <span
                                v-if="isActive(item.url)"
                                class="ml-auto h-1.5 w-1.5 rounded-full bg-primary shrink-0"
                            />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </Collapsible>
        </SidebarMenu>
    </SidebarGroup>
</template>
