<script setup>
import {
    BarElement,
    CategoryScale,
    Chart as ChartJS,
    Legend,
    LinearScale,
    Tooltip,
} from 'chart.js';
import { computed } from 'vue';
import { Bar } from 'vue-chartjs';

ChartJS.register(CategoryScale, LinearScale, BarElement, Tooltip, Legend);

const props = defineProps({
    items: {
        type: Array,
        default: () => [],
    },
});

const data = computed(() => ({
    labels: props.items.map((item) => item.name),
    datasets: [
        {
            label: 'Completion Rate',
            data: props.items.map((item) => item.completion_rate),
            backgroundColor: props.items.map((item) => item.color || '#0F766E'),
            borderRadius: 12,
            maxBarThickness: 32,
        },
    ],
}));

const options = {
    responsive: true,
    maintainAspectRatio: false,
    indexAxis: 'y',
    plugins: {
        legend: {
            display: false,
        },
    },
    scales: {
        x: {
            beginAtZero: true,
            max: 100,
            ticks: {
                callback: (value) => `${value}%`,
            },
            grid: {
                color: 'rgba(148, 163, 184, 0.12)',
            },
        },
        y: {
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
            <p class="text-sm font-semibold text-slate-500">Per Habit Completion Rate</p>
        </div>
        <div class="h-80">
            <Bar :data="data" :options="options" />
        </div>
    </div>
</template>
