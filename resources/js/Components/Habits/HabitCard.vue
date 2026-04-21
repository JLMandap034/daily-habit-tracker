<script setup>
import QuickCheckIn from '@/Components/Habits/QuickCheckIn.vue';
import { formatFrequency, resolveHabitIcon } from '@/Utils/habitOptions';
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    habit: {
        type: Object,
        required: true,
    },
});

const iconComponent = computed(() => resolveHabitIcon(props.habit.icon));
</script>

<template>
    <div class="panel p-5">
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-4">
                <div
                    class="flex h-12 w-12 items-center justify-center rounded-2xl text-white"
                    :style="{ backgroundColor: habit.color || '#0F766E' }"
                >
                    <component :is="iconComponent" class="h-6 w-6" />
                </div>

                <div class="space-y-2">
                    <Link :href="route('habits.show', habit.id)" class="text-lg font-bold text-slate-900 hover:text-teal-700">
                        {{ habit.name }}
                    </Link>
                    <p v-if="habit.description" class="text-sm leading-6 text-slate-600">
                        {{ habit.description }}
                    </p>
                    <div class="flex flex-wrap gap-2 text-xs font-semibold text-slate-500">
                        <span class="rounded-full bg-slate-100 px-3 py-1">{{ formatFrequency(habit) }}</span>
                        <span class="rounded-full bg-slate-100 px-3 py-1">Target {{ habit.target_count }}</span>
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-amber-700">
                            {{ habit.current_streak ?? 0 }} day streak
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <Link :href="route('habits.edit', habit.id)" class="btn-secondary px-4 py-2">Edit</Link>

                <Link
                    v-if="habit.archived_at"
                    :href="route('habits.restore', habit.id)"
                    method="post"
                    as="button"
                    class="btn-secondary px-4 py-2"
                >
                    Restore
                </Link>
                <Link
                    v-else
                    :href="route('habits.archive', habit.id)"
                    method="post"
                    as="button"
                    class="btn-secondary px-4 py-2"
                >
                    Archive
                </Link>
            </div>
        </div>

        <div class="mt-5 grid gap-4 lg:grid-cols-[1fr,0.9fr]">
            <div class="soft-panel p-4">
                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Completion</div>
                        <div class="mt-2 text-2xl font-extrabold text-slate-900">{{ habit.completion_rate ?? 0 }}%</div>
                    </div>
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Current</div>
                        <div class="mt-2 text-2xl font-extrabold text-slate-900">{{ habit.current_streak ?? 0 }}</div>
                    </div>
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Longest</div>
                        <div class="mt-2 text-2xl font-extrabold text-slate-900">{{ habit.longest_streak ?? 0 }}</div>
                    </div>
                </div>
            </div>

            <div class="soft-panel p-4">
                <QuickCheckIn v-if="!habit.archived_at && habit.active" :habit="habit" />
                <div v-else class="text-sm font-medium text-slate-500">
                    Archived habits keep their history but no longer appear in today's check-ins.
                </div>
            </div>
        </div>
    </div>
</template>
