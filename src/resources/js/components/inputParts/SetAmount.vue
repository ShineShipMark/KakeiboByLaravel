<script setup lang="ts">
import {
    NumberField,
    NumberFieldContent,
    NumberFieldDecrement,
    NumberFieldIncrement,
    NumberFieldInput,
} from '@/components/ui/number-field';
import { Label } from '@/components/ui/label'

const amount = defineModel<number | null>();

const props = withDefaults(defineProps<{
    labelText?: string, suffixText?: string,
    min?: number, max?: number
}>(),
    { labelText: '金額', suffixText: '円' });

</script>
<template>
    <NumberField v-model="amount" :min="props.min" :max="props.max">
        <Label for="age-disabled">{{ props.labelText }}</Label>
        <NumberFieldContent>
            <NumberFieldDecrement />
            <NumberFieldInput />
            <NumberFieldIncrement />
        </NumberFieldContent>
    </NumberField>
    <div>{{ props.suffixText }}</div>
</template>