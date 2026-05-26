<script setup lang="ts">
import AppLogoIcon from '@/components/layouts/main/AppLogoIcon.vue';
import type { SidebarProps } from '@/components/ui/sidebar';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarRail } from '@/components/ui/sidebar';
import { Link } from '@inertiajs/vue3';

import NavSecurity from '@/components/layouts/nav/NavSecurity.vue';
import { useTrans } from '@/composables/useTrans';
import { CalendarDays, FileCheck, KeyRound, LayoutDashboard, MapPinHouse, Shield, UserCog, Users2 } from 'lucide-vue-next';
import { computed } from 'vue';
import { route } from 'ziggy-js';
import NavMain from '../nav/NavMain.vue';
import NavUser from '../nav/NavUser.vue';

const props = withDefaults(defineProps<SidebarProps>(), {
    collapsible: 'icon',
});

const { __ } = useTrans();

const data = computed(() => ({
    navMain: [
        {
            title: __('dashboard.title') as string,
            icon: LayoutDashboard,
            url: route('dashboard'),
            isActive: true,
        },
        {
            title: __('common.sidebar.regional_data') as string,
            url: '#',
            icon: MapPinHouse,
            isActive: true,
            items: [
                { title: __('common.sidebar.region') as string, url: route('master-data.region.index') },
                { title: __('common.sidebar.village') as string, url: route('master-data.village.index') },
                { title: __('common.sidebar.group') as string, url: route('master-data.group.index') },
            ],
        },
        {
            title: __('common.sidebar.user_management') as string,
            icon: Users2,
            url: route('master-data.users.index'),
            isActive: true,
        },
        {
            title: __('common.sidebar.scheduling') as string,
            icon: CalendarDays,
            url: route('scheduling.index'),
            isActive: true,
        },
        {
            title: __('attendance.title') as string,
            url: '#',
            icon: FileCheck,
            isActive: true,
            items: [
                { title: __('dashboard.title') as string, url: route('attendance.dashboard.index') },
                { title: __('attendance.title') as string, url: route('attendance.index') },
            ],
        },
    ],
    navSecurity: [
        { title: __('common.sidebar.security.admin') as string, url: route('security.admins.index'), icon: UserCog, isActive: true },
        { title: __('common.sidebar.security.role') as string, url: route('security.roles.index'), icon: Shield, isActive: true },
        { title: __('common.sidebar.security.permission') as string, url: route('security.permissions.index'), icon: KeyRound, isActive: true },
    ],
}));
</script>

<template>
    <Sidebar v-bind="props" class="border-r-0">
        <!-- ── Header: Logo ── -->
        <SidebarHeader class="border-b border-sidebar-border/50 p-4 group-data-[collapsible=icon]:items-center group-data-[collapsible=icon]:p-2">
            <Link :href="route('dashboard')" class="group flex items-center gap-3">
                <!-- Logo icon container -->
                <div
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl p-1.5 text-white transition-transform duration-200 group-hover:scale-105 group-data-[collapsible=icon]:h-8 group-data-[collapsible=icon]:w-8 group-data-[collapsible=icon]:rounded-lg"
                    style="background: linear-gradient(135deg, hsl(162 72% 35%), hsl(176 60% 44%)); box-shadow: 0 4px 10px hsl(162 72% 27% / 0.4)"
                >
                    <AppLogoIcon class="size-full fill-current" />
                </div>

                <!-- App name — hidden when sidebar collapses to icon mode -->
                <div class="flex flex-col overflow-hidden leading-tight group-has-[[data-collapsible=icon]]/sidebar-wrapper:hidden">
                    <span
                        class="text-sm font-bold tracking-tight"
                        style="
                            background: linear-gradient(135deg, hsl(162 72% 40%), hsl(176 75% 55%));
                            -webkit-background-clip: text;
                            -webkit-text-fill-color: transparent;
                            background-clip: text;
                        "
                    >
                        Gen Space
                    </span>
                    <span class="text-[10px] font-medium tracking-widest text-sidebar-foreground/45 uppercase">Admin Panel</span>
                </div>
            </Link>
        </SidebarHeader>

        <!-- ── Content: Navigation ── -->
        <SidebarContent>
            <NavMain :items="data.navMain" />
            <NavSecurity :items="data.navSecurity" />
        </SidebarContent>

        <!-- ── Footer: User menu ── -->
        <SidebarFooter class="border-t border-sidebar-border/50">
            <NavUser />
        </SidebarFooter>

        <SidebarRail />
    </Sidebar>
</template>
