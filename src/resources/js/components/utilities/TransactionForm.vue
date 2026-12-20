<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Card } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Field, FieldSet, FieldGroup, FieldLabel } from '@/components/ui/field';
import { Textarea } from '@/components/ui/textarea';
import { AllocationModal, SetAmount, SetAtDate, SetSelectAccount, SetSelectPurpose } from '@/components/inputParts';
import { useForm, usePage } from '@inertiajs/vue3';
import TransactionController from '@/actions/App/Http/Controllers/TransactionController';
import AllocationController from '@/actions/App/Http/Controllers/AllocationController';
import TypeChangeButtons from '@/components/utilities/TypeChangeButtons.vue';
import type { TransactionData, CategoryData, TransactionType } from '@/types/app-types'
import axios from 'axios';
import FieldError from '../ui/field/FieldError.vue';

// 検索結果のために、TransactionData型を拡張して分配内容を持てるようにする
type TransactionSearchedData = Omit<TransactionData, 'allocations'> & {
    allocations?: Array<{ id: number, amount: number, toAccountId: number, categoryId: number; }>
}
type AllocationItemData = App.Data.Allocation.AllocationItemData;
// 登録内容を送信するために、TransactionData型を拡張してidと分配内容が有無どちらでも可能にして、登録と編集どちらにも対応できる型にする
type TransactionFormType = Omit<TransactionData, 'id' | 'allocations'> & {
    id?: number | null,
    allocations?: Array<AllocationItemData>
}

const page = usePage();
const accounts = computed(() => page.props.accounts);
const allocationItems = computed(() => form.allocations ?? []);

// definePropsで受け取るデータの型を指定して受け取り、オプショナル(?が付いている)なPropsに対して渡される値がない場合のデフォルト値をwithDefaultsで指定する
const props = withDefaults(defineProps<{
    transaction?: TransactionData | TransactionSearchedData, categories: CategoryData[], formId?: string, showSubmitButton?: boolean
}>(), { formId: 'transaction-form', showSubmitButton: false });

// 入力フォームの初期値を設定
const getInitialValues = (): TransactionFormType => {
    // 入力内容があらかじめ渡されている＝編集の場合は初期値として渡された値を設定
    if (props.transaction) {
        return {
            ...props.transaction,
            id: props.transaction.id,
            allocations: props.transaction.allocations ?? []
        };
    }

    // 初期値を設定
    return {
        id: null,
        type: 'expense' as TransactionType, // または該当の Enum 値
        amount: 0,
        date: new Date().toISOString().split('T')[0],
        fromAccountId: null, // ← undefined にならないよう明確に null にする
        toAccountId: null,   // ← undefined にならないよう明確に null にする
        categoryId: null,
        description: '',
        parentTransactionId: null,
        allocations: [],     // ← defaultValues に型注釈 (: TransactionForm) を付けていれば never[] 回避できます
    }
}

// フォームの初期値を入力
const form = useForm<TransactionFormType>(getInitialValues());

// 分配のモーダル開閉の制御
const isAllocationModalOpen = ref<boolean>(false);

const allocationSum = computed(() => allocationItems.value.reduce((sum, itemData) => sum + itemData.amount, 0));
const remainingAmount = computed(() => form.amount - allocationSum.value);

const limitSubmit = computed(() => allocationItems.value.length > 0 && remainingAmount.value !== 0 && form.type === 'income');

// フォーム送信の制御
const handleSubmit = () => {
    if (limitSubmit.value) return;
    // IDが既に存在する＝編集作業の場合、put送信で更新
    if (form.id) {
        form.put(TransactionController.update.url(form.id), {
            onSuccess: () => {
                isAllocationModalOpen.value = false
            }
        });
        // 登録作業の場合、Post送信で登録
    } else {
        form.post(TransactionController.store.url());
    }
}

// 分配モーダルが閉じられた場合、フォームの送信内容に分配内容を格納してフォーム送信を行う
const handleAllocationConfirm = (allocations: AllocationItemData[]): void => {
    form.allocations = allocations;
    handleSubmit();
}

watch(() => [form.type, form.categoryId, form.amount], async () => {
    if (form.type === 'income' && form.categoryId && form.amount > 0) {
        try {
            const response = await axios.get<AllocationItemData[]>(
                AllocationController.preview.url({
                    query: {
                        categoryId: form.categoryId,
                        amount: form.amount
                    }
                })
            );

            form.allocations = response.data;

        } catch (error) {
            console.error('配分データの取得に失敗しました:', error);
        }
    } else {
        form.allocations = [];
    }
})

const categoryNameMap = computed(() => new Map(props.categories.map(cat => [cat.id, cat.name])));
const accountNameMap = computed(() => new Map(accounts.value.map(ac => [ac.id, ac.name])));

const showFromAccount = computed(() => form.type === 'expense' || form.type === 'transfer')
const showToAccount = computed(() => form.type === 'income' || form.type === 'transfer')
const fromAccountLabel = computed(() => form.type === 'transfer' ? '振替元' : '出金元');
const toAccountLabel = computed(() => form.type === 'transfer' ? '振替先' : '入金先');


</script>
<template>
    <Card>
        <form :id="formId" @submit.prevent="handleSubmit"></form>
        <TypeChangeButtons v-model="form" />
        <FieldGroup>
            <FieldSet>
                <FieldGroup>
                    <Field v-if="showFromAccount">
                        <FieldLabel>{{ fromAccountLabel }}</FieldLabel>
                        <SetSelectAccount v-model="form.fromAccountId" />
                    </Field>
                    <Field v-if="showToAccount">
                        <FieldLabel>{{ toAccountLabel }}</FieldLabel>
                        <SetSelectAccount v-model="form.toAccountId" />
                    </Field>
                    <Field>
                        <FieldLabel>
                            目的
                        </FieldLabel>
                        <SetSelectPurpose v-model:category-id="form.categoryId" :transaction-type="form.type" />
                    </Field>
                    <Field>
                        <SetAmount v-model="form.amount" />
                    </Field>
                    <Field v-if="allocationItems.length > 0 && form.type === 'income'">
                        <div v-for="item in allocationItems" :key="item.categoryId">
                            <Card>
                                {{ accountNameMap.get(item.toAccountId ?? 0) }}
                            </Card>
                            <SetAmount v-model="item.amount" :label-text="categoryNameMap.get(item.categoryId)" />
                        </div>
                        <Card v-if="remainingAmount === 0">
                            配分完了
                        </Card>
                        <Card v-else-if="remainingAmount < 0">
                            超過：{{ remainingAmount.toLocaleString() }}円
                        </Card>
                        <Card v-else>
                            残額：{{ remainingAmount.toLocaleString() }}円
                        </Card>
                    </Field>
                    <FieldError :errors="[form.errors.allocations]" />
                    <Field>
                        <SetAtDate v-model="form.date" />
                    </Field>
                    <Field>
                        <Textarea :model-value="form.description ?? undefined"
                            @update:model-value="form.description = $event ? String($event) : null"
                            placeholder="Type your message here." />
                    </Field>
                </FieldGroup>
            </FieldSet>

            <AllocationModal v-model:open="isAllocationModalOpen" :total-amount="form.amount" :categories="categories"
                :initial-allocations="form.allocations" @close="isAllocationModalOpen = false"
                @confirm="handleAllocationConfirm" />

            <Field>
                <Button v-if="showSubmitButton" type="submit" :disabled="form.processing || limitSubmit">{{ form.id ?
                    '更新する' : '登録する'
                    }}</Button>
            </Field>
        </FieldGroup>
    </Card>
</template>
