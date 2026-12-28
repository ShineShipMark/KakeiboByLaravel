<script setup lang='ts'>
import {
    Sidebar,
    SidebarContent,
    SidebarGroup,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarFooter,
    SidebarHeader
} from '@/components/ui/sidebar';
import TransactionController from '@/actions/App/Http/Controllers/TransactionController';
import AllocationRuleController from '@/actions/App/Http/Controllers/AllocationRuleController';
import HomeController from '@/actions/App/Http/Controllers/HomeController';
import GraphController from '@/actions/App/Http/Controllers/GraphController';

const menuItems = [
    { title: 'ホーム', url: HomeController.index.url() },
    { title: '入力', url: TransactionController.create.url() },
    { title: '履歴', url: TransactionController.index.url() },
    { title: '配分ルール一覧', url: AllocationRuleController.index.url() },
    { title: 'グラフ', url: GraphController.index.url() }
]

</script>
<template>
    <Sidebar>
        <SidebarHeader>
            <div class="flex items-center gap-2 font-bold text-tl text-primary">
                <span>家計簿</span>
            </div>
        </SidebarHeader>
        <SidebarContent>
            <SidebarGroup class="bg-[oklch(0.80_0.08_200)] text-white px-3 py-1 rounded-md mb-2">
                <SidebarGroupLabel>メニュー</SidebarGroupLabel>
                <SidebarMenu class=" rounded-lg p-1">
                    <SidebarMenuItem v-for="item in menuItems" :key="item.title">
                        <SidebarMenuButton as-child
                            class="bg-sidebar-btn text-sidebar-btn-fg hover:bg-sidebar-btn-hover transition-colors rounded-md my-1">
                            <a :href="item.url" class="flex items-center gap-3 w-full">
                                <span>{{ item.title }}</span>
                            </a>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarGroup>
        </SidebarContent>

        <SidebarFooter class="p-4 border-t gap-2">
            <span>2026-07</span>
        </SidebarFooter>
    </Sidebar>
</template>