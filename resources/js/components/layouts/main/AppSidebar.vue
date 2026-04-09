<script setup lang="ts">
import type { SidebarProps } from '@/components/ui/sidebar';

import { MapPinHouse, Users } from 'lucide-vue-next';

import NavUserManagement from '@/components/layouts/nav/NavSetting.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarRail } from '@/components/ui/sidebar';
import { route } from 'ziggy-js';
import NavMain from '../nav/NavMain.vue';
import NavUser from '../nav/NavUser.vue';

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
    navMain: [
        {
            title: 'Master Data',
            url: '#',
            icon: MapPinHouse,
            isActive: true,
            items: [
                // {
                //     title: 'Province',
                //     url: route('master-data.province.index'),
                // },
                // {
                //     title: 'Regencies',
                //     url: route('master-data.regency.index'),
                // },
                // {
                //     title: 'Region',
                //     url: route('master-data.region.index'),
                // },
                {
                    title: 'Village',
                    url: route('master-data.village.index'),
                },
                {
                    title: 'Group',
                    url: route('master-data.group.index'),
                },
            ],
        },
        {
            title: 'User Management',
            url: '#',
            icon: Users,
            isActive: true,
            items: [
                {
                    title: 'User',
                    url: route('master-data.users.index'),
                },
            ],
        },
    ],
    navSetting: [
        {
            title: 'Admin Management',
            url: '#',
            icon: Users,
            isActive: true,
            items: [
                {
                    title: 'Admin',
                    url: route('settings.admins.index'),
                },
                {
                    title: 'Role',
                    url: route('settings.roles.index'),
                },
                {
                    title: 'Permission',
                    url: route('settings.permissions.index'),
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
            <NavMain :items="data.navMain" />
            <NavUserManagement :items="data.navSetting" />
        </SidebarContent>
        <SidebarFooter>
            <NavUser :user="data.user" />
        </SidebarFooter>
        <SidebarRail />
    </Sidebar>
</template>
