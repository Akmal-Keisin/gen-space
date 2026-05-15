<script setup lang="ts">
import type { SidebarProps } from '@/components/ui/sidebar';

import { KeyRound, MapPinHouse, Shield, UserCog, Users2 } from 'lucide-vue-next';

import NavSecurity from '@/components/layouts/nav/NavSecurity.vue';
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
            title: 'Data Regional',
            url: '#',
            icon: MapPinHouse,
            isActive: true,
            items: [
                {
                    title: 'Daerah',
                    url: route('master-data.region.index'),
                },
                {
                    title: 'Desa',
                    url: route('master-data.village.index'),
                },
                {
                    title: 'Kelompok',
                    url: route('master-data.group.index'),
                },
            ],
        },
        {
            title: 'Manajemen User',
            icon: Users2,
            url: route('master-data.users.index'),
            isActive: true,
        },
    ],
    navSecurity: [
        {
            title: 'Admin',
            url: route('security.admins.index'),
            icon: UserCog,
            isActive: true,
        },
        {
            title: 'Role',
            url: route('security.roles.index'),
            icon: Shield,
            isActive: true,
        },
        {
            title: 'Permission',
            url: route('security.permissions.index'),
            icon: KeyRound,
            isActive: true,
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
            <NavSecurity :items="data.navSecurity" />
        </SidebarContent>
        <SidebarFooter>
            <NavUser :user="data.user" />
        </SidebarFooter>
        <SidebarRail />
    </Sidebar>
</template>
