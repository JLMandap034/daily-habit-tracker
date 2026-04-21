<script setup>
import PageHeader from '@/Components/Ui/PageHeader.vue';
import StatCard from '@/Components/Ui/StatCard.vue';
import CompletionTrendChart from '@/Charts/CompletionTrendChart.vue';
import HabitPerformanceChart from '@/Charts/HabitPerformanceChart.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    analytics: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head title="Analytics" />

    <AuthenticatedLayout>
        <div class="space-y-8">
            <PageHeader
                title="Consistency analytics"
                description="Review the long view across daily execution, streak quality, and which habits are carrying the most momentum."
            />

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                <StatCard label="Active Habits" :value="analytics.summary.active_habits" hint="Currently active" />
                <StatCard label="Due Today" :value="analytics.summary.due_today" hint="Scheduled now" />
                <StatCard label="Completed Today" :value="analytics.summary.completed_today" hint="Already done" />
                <StatCard label="Today Rate" :value="`${analytics.summary.today_completion_rate}%`" hint="Current pace" />
                <StatCard label="Best Streak" :value="analytics.summary.best_current_streak" hint="Strongest live habit" />
            </div>

            <div class="grid gap-4 xl:grid-cols-2">
                <CompletionTrendChart title="Weekly Completion Trend" :chart="analytics.weekly.chart" />
                <CompletionTrendChart title="Monthly Completion Trend" :chart="analytics.monthly.chart" />
            </div>

            <div class="grid gap-4 xl:grid-cols-[1.1fr,0.9fr]">
                <HabitPerformanceChart :items="analytics.per_habit" />

                <div class="panel overflow-hidden">
                    <div class="border-b border-slate-200/70 px-5 py-4">
                        <p class="text-sm font-semibold text-slate-500">Habit Breakdown</p>
                    </div>
                    <div class="divide-y divide-slate-200/70">
                        <div
                            v-for="habit in analytics.per_habit"
                            :key="habit.habit_id"
                            class="grid grid-cols-[1.4fr,0.9fr,0.9fr] gap-4 px-5 py-4 text-sm"
                        >
                            <div>
                                <div class="font-semibold text-slate-900">{{ habit.name }}</div>
                                <div class="text-slate-500">{{ habit.completed_periods }}/{{ habit.scheduled_periods }} completed</div>
                            </div>
                            <div class="font-semibold text-slate-700">
                                {{ habit.current_streak }} current
                            </div>
                            <div class="text-right font-bold text-slate-900">
                                {{ habit.completion_rate }}%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
