<script setup lang="ts">
import {
    Select,
    SelectContent,
    SelectItem,
    SelectGroup,
    SelectLabel,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select'
import { TransactionTypeWithAll } from '@/types/vue-types';
import { usePage } from '@inertiajs/vue3';
import { computed, watch } from 'vue';
import Card from '../ui/card/Card.vue';

type TransactionType = TransactionTypeWithAll

const props = defineProps<{ transactionType: TransactionType }>()

const page = usePage();

const categories = computed(() => page.props.categories);

// 3. v-model:categoryId と同期するモデル定義
const categoryId = defineModel<number | null>('categoryId')

// 4. 種別（transactionType）に合わせてカテゴリを自動絞り込み
const filteredCategories = computed(() => {
    if (props.transactionType === 'all') return categories.value;
    return categories.value.filter((cat) => {
        return cat.type === props.transactionType
    })
})

// 5. 種別が変わったら選択中の ID を自動リセット
watch(() => props.transactionType, () => {
    categoryId.value = null
})

</script>

<template>
    <Select v-if="filteredCategories.length > 0" v-model="categoryId">
        <SelectTrigger class="w-[180px]">
            <SelectValue placeholder="目的を選択" />
        </SelectTrigger>
        <SelectContent>
            <Card>目的</Card>
            <SelectGroup :key="parent.id" v-for="parent in filteredCategories">
                <SelectLabel>{{ parent.name }}</SelectLabel>
                <SelectItem :key="child.id" v-for="child in parent.children" :value="child.id">
                    {{ child.name }}
                </SelectItem>
            </SelectGroup>
        </SelectContent>
    </Select>
    <div v-else class="text-sm text-gray-500 italic">
        ※選択可能なカテゴリがありません
    </div>
</template>