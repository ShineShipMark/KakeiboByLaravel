<script setup lang="ts">
import AllocationRuleController from '@/actions/App/Http/Controllers/AllocationRuleController';
import Button from '@/components/ui/button/Button.vue';
import Card from '@/components/ui/card/Card.vue';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

type GetAllocationRuleData = App.Data.Allocation.GetAllocationRuleData;


const props = defineProps<{ ruleIndex: GetAllocationRuleData[] }>();

const ruleIndex = computed(() => props.ruleIndex);

const page = usePage();

const categoryMap = computed(() => {
    return new Map<number, { name: string, parentName: string }>(
        page.props.categories.flatMap(pc => pc.children?.map(cc => [cc.id, { name: cc.name, parentName: pc.name }]) ?? []))
});

const status = (isActive: boolean): string => {
    return isActive ? '有効' : '無効';
}
</script>
<template>
    <div>
        <Card>
            <Link :href="AllocationRuleController.create.url()">新規作成</Link>
        </Card>
        <Table>
            <TableHeader>
                <TableRow>
                    <TableHead>分配ルール名</TableHead>
                    <TableHead>カテゴリ名</TableHead>
                    <TableHead>状態</TableHead>
                    <TableHead>編集</TableHead>
                    <TableHead>削除</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow v-for="rule in ruleIndex" :key="rule.id">
                    <TableCell>{{ rule.name }}</TableCell>
                    <TableCell>{{ categoryMap.get(rule.incomeCategoryId) }}</TableCell>
                    <TableCell>{{ status(rule.isActive) }}</TableCell>
                    <Button type="button" @click="AllocationRuleController.edit.url(rule.id)">編集</Button>
                    <Button type="button" @click="AllocationRuleController.destroy.url(rule.id)">削除</Button>
                </TableRow>
            </TableBody>
        </Table>
    </div>
</template>