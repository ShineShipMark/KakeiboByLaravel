<script setup lang="ts">
import { Chart as ChartJS, ArcElement, Tooltip, Legend } from 'chart.js'
import type { ChartData } from 'chart.js'
import { Pie } from 'vue-chartjs'
import { computed } from 'vue';
import { SetAtDate } from '@/components/inputParts';
import { useForm } from '@inertiajs/vue3';
import GraphController from '@/actions/App/Http/Controllers/GraphController';
import Button from '@/components/ui/button/Button.vue';
import FieldError from '@/components/ui/field/FieldError.vue';
import { Card } from '@/components/ui/card';

ChartJS.register(ArcElement, Tooltip, Legend)

type GraphData = App.Data.Graph.GraphData;
type GraphFilterData = App.Data.Graph.GraphFilterData;

const props = defineProps<{ graphData: GraphData[], filters: GraphFilterData }>();

const form = useForm<GraphFilterData>({
    startDate: props.filters.startDate,
    endDate: props.filters.endDate
});

const chartData = computed<ChartData<'pie'>>(() => {
    const amounts = props.graphData.map((data) => data.total);
    const categoryNames = props.graphData.map((data) => data.categoryName);

    return {
        labels: categoryNames,
        datasets: [{
            data: amounts,
            backgroundColor: ['#60a5fa', '#f87171', '#34d399', '#fbbf24', '#a78bfa', '#f472b6']
        }]
    }
})

const formSubmit = () => {
    form.get(GraphController.index.url(), {
        preserveState: true,
        preserveScroll: true,
    })
}

</script>
<template>
    <Card>

        <form @submit.prevent="formSubmit()">
            <SetAtDate v-model="form.startDate" />
            ～
            <SetAtDate v-model="form.endDate" />
            <Button type="submit" :disabled="form.processing">検索</Button>
        </form>
        <FieldError :errors="[form.errors.startDate]" />
        <FieldError :errors="[form.errors.endDate]" />

        <div v-if="graphData.length > 0">
            <Pie :data="chartData" />
        </div>
        <div v-else>
            データが存在しません。
        </div>
    </Card>
</template>