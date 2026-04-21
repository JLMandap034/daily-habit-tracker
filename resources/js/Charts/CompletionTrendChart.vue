<script setup>
import {
    CategoryScale,
    Chart as ChartJS,
    Filler,
    Legend,
    LineElement,
    LinearScale,
    PointElement,
    Tooltip,
} from 'chart.js';
import { computed } from 'vue';
import { Line } from 'vue-chartjs';

ChartJS.register(CategoryScale, LinearScale, PointElement, LineElement, Filler, Tooltip, Legend);

const props = defineProps({
    title: {
        type: String,
        required: true,
    },
    chart: {
        type: Object,
        required: true,
    },
});

const data = computed(() => ({
    labels: props.chart.labels,
    datasets: [
        {
            label: 'Scheduled',
            data: props.chart.scheduled,
            borderColor: '#CBD5E1',
            backgroundColor: 'rgba(203,213,225,0.16)',
            tension: 0.35,
            fill: true,
        },
        {
            label: 'Completed',
            data: props.chart.completed,
            borderColor: '#0F766E',
            backgroundColor: 'rgba(15,118,110,0.12)',
            tension: 0.35,
            fill: true,
        },
    ],
}));

const options = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'bottom',
            labels: {
                usePointStyle: true,
                boxWidth: 10,
            },
        },
    },
    scales: {
        y: {
            beginAtZero: true,
            ticks: {
                precision: 0,
            },
            grid: {
                color: 'rgba(148, 163, 184, 0.12)',
            },
        },
        x: {
            grid: {
                display: false,
            },
        },
    },
};
</script>

<template>
    <div class="panel p-5">
        <div class="mb-4">
            <p class="text-sm font-semibold text-slate-500">{{ title }}</p>
        </div>
        <div class="h-72">
            <Line :data="data" :options="options" />
        </div>
    </div>
</template>
