<script setup lang="ts">
import type { SidebarProps } from '@/components/ui/sidebar';

import NavMain from '@/components/layouts/nav/NavMain.vue';
import NavUser from '@/components/layouts/nav/NavUser.vue';
import { MapPinHouse, Shield, Users } from 'lucide-vue-next';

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
    navMain: [
        {
            title: 'Users',
            url: '#',
            icon: Users,
            isActive: true,
        },
    ],
    navSetting: [
        {
            title: 'Master Data Regional',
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
            title: 'Role & Permission',
            url: '#',
            icon: Shield,
            isActive: true,
            items: [
                {
                    title: 'Assign Role',
                    url: route('master-data.users.index'),
                },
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
            <NavMain :items="data.navMain" />
            <NavSetting :items="data.navSetting" />
        </SidebarContent>
        <SidebarFooter>
            <NavUser :user="data.user" />
        </SidebarFooter>
        <SidebarRail />
    </Sidebar>
</template>
