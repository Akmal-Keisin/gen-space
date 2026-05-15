<script setup lang="ts">
import type { SidebarProps } from '@/components/ui/sidebar';

import { Calendar, KeyRound, MapPinHouse, Shield, UserCog, Users2 } from 'lucide-vue-next';

import NavSecurity from '@/components/layouts/nav/NavSecurity.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarRail } from '@/components/ui/sidebar';
import { useTrans } from '@/composables/useTrans';
import { computed } from 'vue';
import { route } from 'ziggy-js';
import NavMain from '../nav/NavMain.vue';
import NavUser from '../nav/NavUser.vue';

const props = withDefaults(defineProps<SidebarProps>(), {
    collapsible: 'icon',
});

const { __ } = useTrans();

const data = computed(() => ({
    user: {
        name: 'shadcn',
        email: 'm@example.com',
        avatar: '/avatars/shadcn.jpg',
    },
    navMain: [
        {
            title: __('common.sidebar.regional_data'),
            url: '#',
            icon: MapPinHouse,
            isActive: true,
            items: [
                {
                    title: __('common.sidebar.region'),
                    url: route('master-data.region.index'),
                },
                {
                    title: __('common.sidebar.village'),
                    url: route('master-data.village.index'),
                },
                {
                    title: __('common.sidebar.group'),
                    url: route('master-data.group.index'),
                },
            ],
        },
        {
            title: __('common.sidebar.user_management'),
            icon: Users2,
            url: route('master-data.users.index'),
            isActive: true,
        },
        {
            title: __('common.sidebar.schedule_management'),
            icon: Calendar,
            url: '#',
            isActive: true,
            items: [
                {
                    title: __('common.sidebar.schedule_template'),
                    url: route('schedule.templates.index'),
                },
            ],
        },
    ],
    navSecurity: [
        {
            title: __('common.sidebar.security.admin'),
            url: route('security.admins.index'),
            icon: UserCog,
            isActive: true,
        },
        {
            title: __('common.sidebar.security.role'),
            url: route('security.roles.index'),
            icon: Shield,
            isActive: true,
        },
        {
            title: __('common.sidebar.security.permission'),
            url: route('security.permissions.index'),
            icon: KeyRound,
            isActive: true,
        },
    ],
}));
</script>

<template>
    <Sidebar v-bind="props">
        <SidebarHeader>
            <!-- <TeamSwitcher :teams="data.teams" /> -->
        </SidebarHeader>
        <SidebarContent>
            <NavMain :items="data.navMain" />
            <NavSecurity :items="data.navSecurity" />
        </SidebarContent>
        <SidebarFooter>
            <NavUser :user="data.user" />
        </SidebarFooter>
        <SidebarRail />
    </Sidebar>
</template>
