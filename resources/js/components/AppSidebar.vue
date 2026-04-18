<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { LayoutGrid } from 'lucide-vue-next';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child class="h-auto gap-2 px-2 py-2.5">
                        <Link :href="dashboard()" class="flex items-center gap-3 flex-1">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg overflow-hidden flex-shrink-0">
                                <img src="/saint-peters-logo.jpeg" alt="Saint Peters" class="h-full w-full object-cover" />
                            </div>
                            <div class="flex flex-col gap-0.5 text-left group-data-[collapsible=icon]:hidden">
                                <p class="text-xs font-semibold text-gray-900">Saint Peters</p>
                                <p class="text-xs text-gray-500">Birthday Tracker</p>
                            </div>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
