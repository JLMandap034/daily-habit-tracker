<script setup>
import HabitCard from '@/Components/Habits/HabitCard.vue';
import EmptyState from '@/Components/Ui/EmptyState.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import StatCard from '@/Components/Ui/StatCard.vue';
import CompletionTrendChart from '@/Charts/CompletionTrendChart.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    analytics: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <div class="space-y-8">
            <PageHeader
                title="Your consistency dashboard"
                description="See what is due today, protect your streaks, and keep an eye on the patterns that actually matter."
            >
                <template #actions>
                    <Link :href="route('habits.create')" class="btn-primary">New Habit</Link>
                </template>
            </PageHeader>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                <StatCard label="Active Habits" :value="analytics.summary.active_habits" hint="Currently in rotation" />
                <StatCard label="Due Today" :value="analytics.summary.due_today" hint="Scheduled for today" />
                <StatCard label="Completed Today" :value="analytics.summary.completed_today" hint="Already checked in" />
                <StatCard label="Today Rate" :value="`${analytics.summary.today_completion_rate}%`" hint="Completion percentage" />
                <StatCard label="Best Current Streak" :value="analytics.summary.best_current_streak" hint="Longest live run" />
            </div>

            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="eyebrow">Today’s Habits</p>
                        <h2 class="text-2xl font-bold text-slate-900">Today’s check-in list</h2>
                    </div>
                    <Link :href="route('habits.index')" class="btn-secondary">Manage All Habits</Link>
                </div>

                <div v-if="analytics.today.habits.length" class="grid gap-4">
                    <HabitCard
                        v-for="habit in analytics.today.habits"
                        :key="habit.id"
                        :habit="habit"
                    />
                </div>
                <EmptyState
                    v-else
                    title="No habits scheduled for today"
                    description="Create a daily habit or pick specific weekdays so your dashboard always knows what to surface."
                >
                    <template #actions>
                        <Link :href="route('habits.create')" class="btn-primary">Create a Habit</Link>
                    </template>
                </EmptyState>
            </section>

            <div class="grid gap-4 xl:grid-cols-2">
                <CompletionTrendChart title="Weekly Momentum" :chart="analytics.weekly.chart" />
                <CompletionTrendChart title="Monthly Momentum" :chart="analytics.monthly.chart" />
            </div>

            <div class="panel overflow-hidden">
                <div class="border-b border-slate-200/70 px-5 py-4">
                    <p class="text-sm font-semibold text-slate-500">Streak Leaderboard</p>
                </div>
                <div class="divide-y divide-slate-200/70">
                    <div
                        v-for="item in analytics.streaks"
                        :key="item.habit_id"
                        class="flex items-center justify-between gap-4 px-5 py-4"
                    >
                        <div>
                            <div class="font-semibold text-slate-900">{{ item.name }}</div>
                            <div class="text-sm text-slate-500">Longest: {{ item.longest }} days</div>
                        </div>
                        <div class="rounded-full bg-amber-100 px-4 py-2 text-sm font-bold text-amber-700">
                            {{ item.current }} live
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
