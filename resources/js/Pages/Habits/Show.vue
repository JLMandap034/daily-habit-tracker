<script setup>
import QuickCheckIn from '@/Components/Habits/QuickCheckIn.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import StatCard from '@/Components/Ui/StatCard.vue';
import CompletionTrendChart from '@/Charts/CompletionTrendChart.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatReadableWeekdayDate } from '@/Utils/date';
import { formatFrequency, resolveHabitIcon } from '@/Utils/habitOptions';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    habit: {
        type: Object,
        required: true,
    },
    analytics: {
        type: Object,
        required: true,
    },
});

const iconComponent = computed(() => resolveHabitIcon(props.habit.icon));
</script>

<template>
    <Head :title="habit.name" />

    <AuthenticatedLayout>
        <div class="space-y-8">
            <PageHeader
                :title="habit.name"
                :description="habit.description || 'Track this habit over time, update today\'s progress, and inspect the underlying pattern.'"
            >
                <template #actions>
                    <Link :href="route('habits.edit', habit.id)" class="btn-secondary">Edit Habit</Link>
                    <Link :href="route('habits.index')" class="btn-secondary">Back</Link>
                </template>
            </PageHeader>

            <div class="grid gap-4 xl:grid-cols-[1.15fr,0.85fr]">
                <div class="panel p-6">
                    <div class="flex items-start gap-4">
                        <div
                            class="flex h-14 w-14 items-center justify-center rounded-2xl text-white"
                            :style="{ backgroundColor: habit.color || '#0F766E' }"
                        >
                            <component :is="iconComponent" class="h-7 w-7" />
                        </div>
                        <div class="space-y-3">
                            <div class="flex flex-wrap gap-2 text-xs font-semibold text-slate-500">
                                <span class="rounded-full bg-slate-100 px-3 py-1">{{ formatFrequency(habit) }}</span>
                                <span class="rounded-full bg-slate-100 px-3 py-1">Target {{ habit.target_count }}</span>
                                <span
                                    class="rounded-full px-3 py-1"
                                    :class="habit.archived_at ? 'bg-slate-100 text-slate-600' : 'bg-emerald-100 text-emerald-700'"
                                >
                                    {{ habit.archived_at ? 'Archived' : 'Active' }}
                                </span>
                            </div>
                            <p class="text-sm leading-7 text-slate-600">
                                {{ habit.description || 'No description added yet.' }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <QuickCheckIn v-if="!habit.archived_at && habit.active" :habit="habit" />
                        <div v-else class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-500">
                            This habit is archived, so new check-ins are paused while its history stays intact.
                        </div>
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-3 xl:grid-cols-1">
                    <StatCard label="Current Streak" :value="analytics.streaks.current" hint="Consecutive scheduled wins" />
                    <StatCard label="Longest Streak" :value="analytics.streaks.longest" hint="Best run so far" />
                    <StatCard label="Completion Rate" :value="`${analytics.completion.rate}%`" hint="All scheduled periods" />
                </div>
            </div>

            <div class="grid gap-4 xl:grid-cols-2">
                <CompletionTrendChart title="Weekly Progress" :chart="analytics.weekly.chart" />
                <CompletionTrendChart title="Monthly Progress" :chart="analytics.monthly.chart" />
            </div>

            <div class="grid gap-4 xl:grid-cols-[1fr,0.72fr]">
                <div class="panel overflow-hidden">
                    <div class="border-b border-slate-200/70 px-5 py-4">
                        <p class="text-sm font-semibold text-slate-500">Recent Check-ins</p>
                    </div>
                    <div class="divide-y divide-slate-200/70">
                        <div
                            v-for="log in analytics.recent_logs"
                            :key="log.id"
                            class="flex items-center justify-between gap-4 px-5 py-4"
                        >
                            <div>
                                <div class="font-semibold text-slate-900">{{ formatReadableWeekdayDate(log.log_date) }}</div>
                                <div class="text-sm text-slate-500">
                                    {{ log.notes || 'No note added.' }}
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-bold text-slate-900">{{ log.progress_count }}/{{ habit.target_count }}</div>
                                <div
                                    class="text-sm font-semibold"
                                    :class="log.completed ? 'text-emerald-600' : 'text-slate-500'"
                                >
                                    {{ log.completed ? 'Completed' : 'Incomplete' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="panel p-5">
                    <p class="text-sm font-semibold text-slate-500">Habit Actions</p>
                    <div class="mt-5 flex flex-col gap-3">
                        <Link :href="route('habits.edit', habit.id)" class="btn-secondary text-center">Edit Habit</Link>
                        <Link
                            v-if="habit.archived_at"
                            :href="route('habits.restore', habit.id)"
                            method="post"
                            as="button"
                            class="btn-secondary"
                        >
                            Restore Habit
                        </Link>
                        <Link
                            v-else
                            :href="route('habits.archive', habit.id)"
                            method="post"
                            as="button"
                            class="btn-secondary"
                        >
                            Archive Habit
                        </Link>
                        <Link
                            :href="route('habits.destroy', habit.id)"
                            method="delete"
                            as="button"
                            class="btn-danger"
                        >
                            Delete Habit
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
