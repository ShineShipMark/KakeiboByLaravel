<script setup lang='ts'>
import { Card } from '@/components/ui/card';
import { FieldGroup, Field, FieldLabel, FieldSet } from '@/components/ui/field';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { SetAmount, SetSelectAccount, SetSelectPurpose } from '@/components/inputParts';
import { Button } from '@/components/ui/button';
import { computed } from 'vue';
import AllocationRuleController from '@/actions/App/Http/Controllers/AllocationRuleController';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import FieldError from '@/components/ui/field/FieldError.vue';

type SaveAllocationRuleItemData = App.Data.Allocation.SaveAllocationRuleItemData;
type SaveAllocationRuleData = App.Data.Allocation.SaveAllocationRuleData;
type GetAllocationRuleData = App.Data.Allocation.GetAllocationRuleData;

const props = defineProps<{ rule?: GetAllocationRuleData }>()

const rule = computed(() => props.rule);

const page = usePage();

const categories = computed(() => page.props.categories);

const rule_items = computed(() => categories.value.filter(category => category.type === 'expense'));

const initialItem = (categoryId: number, priority_num: number): SaveAllocationRuleItemData => {
    return {
        id: null,
        toAccountId: null,
        categoryId: categoryId,
        type: 'fixed' as const,
        amount: 0,
        percentage: 0,
        priority: priority_num,
    }
}


const getInitialData = (): SaveAllocationRuleData => {
    if (props.rule) {
        return {
            name: props.rule.name,
            incomeCategoryId: props.rule.incomeCategoryId,
            isActive: props.rule.isActive,
            items: props.rule.items,
        }
    }
    return {
        name: '',
        incomeCategoryId: null,
        isActive: true,
        items: [],
    }
}

const form = useForm<SaveAllocationRuleData>(getInitialData());

const categoryNameMap = computed(() => new Map(categories.value.map(cat => [cat.id, cat.name])));

// フォーム送信の制御
const handleSubmit = () => {
    const submitForm = form.transform((data) => ({
        ...data,
        items: data.items.map((item, index) => { return { ...item, priority: index + 1 } })
    }));
    // IDが既に存在する＝編集作業の場合、put送信で更新
    if (rule.value?.id) {
        submitForm.put(AllocationRuleController.update.url(rule.value.id));
        // 登録作業の場合、Post送信で登録
    } else {
        submitForm.post(AllocationRuleController.store.url());
    }
}

const handleTypeChange = (item: SaveAllocationRuleItemData, newType: App.Enum.AllocationType) => {
    item.type = newType;
}

const hasItem = (rowCategoryId: number) => {
    if (form.items.some(item => item.categoryId === rowCategoryId)) return true;
    return false;
}

const toggleItems = (rowCategoryId: number) => {
    if (hasItem(rowCategoryId)) {
        form.items = form.items.filter(item => item.categoryId !== rowCategoryId);
    } else {
        form.items.push(initialItem(rowCategoryId, form.items.length + 1));
    }
}

</script>

<template>
    <Card>
        <Link :href="AllocationRuleController.index.url()">一覧</Link>
        <form @submit.prevent="handleSubmit">
            <Card>
                <FieldGroup>
                    <FieldSet>
                        <FieldGroup>
                            <Input v-model="form.name" placeholder="ルール名" />
                            <FieldLabel>収入カテゴリ</FieldLabel>
                            <SetSelectPurpose transaction-type="income" v-model:category-id="form.incomeCategoryId" />
                        </FieldGroup>
                    </FieldSet>
                </FieldGroup>
                <FieldError :errors="[form.errors.incomeCategoryId]" />
            </Card>
            <Card>
                配分先
                <FieldGroup>
                    <FieldSet>
                        <FieldGroup>
                            <Label v-for="category in rule_items" :key="category.id">
                                {{ category.name }}
                                <input type="checkbox" :checked="hasItem(category.id)"
                                    @change="toggleItems(category.id)" />
                            </Label>
                        </FieldGroup>
                    </FieldSet>
                </FieldGroup>
            </Card>
            <Card v-for="item in form.items" :key="item.categoryId">

                <FieldGroup>
                    <FieldSet>
                        <FieldGroup>
                            <FieldLabel>
                                {{ categoryNameMap.get(item.categoryId) }}
                            </FieldLabel>
                            <Field>
                                <SetSelectAccount v-model="item.toAccountId" />
                            </Field>
                            <Field>
                                <Button type="button" :variant="item.type === 'percentage' ? 'default' : 'outline'"
                                    @click="handleTypeChange(item, 'percentage')">
                                    割合
                                </Button>
                                <Button type="button" :variant="item.type === 'fixed' ? 'default' : 'outline'"
                                    @click="handleTypeChange(item, 'fixed')">
                                    数値
                                </Button>
                            </Field>
                            <Field>
                                <SetAmount labelText="割合" suffixText="%" :min="0" :max="100"
                                    v-if="item.type === 'percentage'" v-model="item.percentage" />
                            </Field>
                            <Field>
                                <SetAmount :min="0" v-if="item.type === 'fixed'" v-model="item.amount" />
                            </Field>
                        </FieldGroup>
                    </FieldSet>
                </FieldGroup>
            </Card>

            <FieldError :errors="[form.errors.items]" />
            <Field>
                <Button type="submit" :disabled="form.processing">登録する</Button>
            </Field>
        </form>
    </Card>
</template>