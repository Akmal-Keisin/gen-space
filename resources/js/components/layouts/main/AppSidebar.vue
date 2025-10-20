<script setup lang="ts">
import type { SidebarProps } from '@/components/ui/sidebar';

import NavUser from '@/components/layouts/nav/NavUser.vue';
import { MapPinHouse, Shield } from 'lucide-vue-next';

import NavSetting from '@/components/layouts/nav/NavSetting.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarRail } from '@/components/ui/sidebar';
import { route } from 'ziggy-js';

const props = withDefaults(defineProps<SidebarProps>(), {
    collapsible: 'icon',
});

// This is sample data.
const data = {
    user: {
        name: 'shadcn',
        email: 'm@example.com',
        avatar: '/avatars/shadcn.jpg',
    },
    navSetting: [
        {
            title: 'Master Data',
            url: '#',
            icon: MapPinHouse,
            isActive: true,
            items: [
                {
                    title: 'Province',
                    url: route('master-data.province.index'),
                },
                {
                    title: 'Regencies',
                    url: route('master-data.regency.index'),
                },
                {
                    title: 'Region',
                    url: route('master-data.region.index'),
                },
                {
                    title: 'Village',
                    url: route('master-data.village.index'),
                },
                {
                    title: 'Group',
                    url: route('master-data.group.index'),
                },
                {
                    title: 'User',
                    url: route('master-data.users.index'),
                },
            ],
        },
        {
            title: 'Admin Settings',
            url: '#',
            icon: Shield,
            isActive: true,
            items: [
                {
                    title: 'Role',
                    url: '#',
                },
                {
                    title: 'Permission',
                    url: '#',
                },
            ],
        },
    ],
};
</script>

<template>
    <Sidebar v-bind="props">
        <SidebarHeader>
            <!-- <TeamSwitcher :teams="data.teams" /> -->
        </SidebarHeader>
        <SidebarContent>
            <!-- <NavMain :items="data.navMain" /> -->
            <NavSetting :items="data.navSetting" />
        </SidebarContent>
        <SidebarFooter>
            <NavUser :user="data.user" />
        </SidebarFooter>
        <SidebarRail />
    </Sidebar>
</template>
