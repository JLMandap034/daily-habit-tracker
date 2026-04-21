<script setup>
import HabitCard from '@/Components/Habits/HabitCard.vue';
import EmptyState from '@/Components/Ui/EmptyState.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    habits: {
        type: Array,
        default: () => [],
    },
});

const activeHabits = computed(() => props.habits.filter((habit) => !habit.archived_at));
const archivedHabits = computed(() => props.habits.filter((habit) => habit.archived_at));
</script>

<template>
    <Head title="Habits" />

    <AuthenticatedLayout>
        <div class="space-y-8">
            <PageHeader
                title="Habit library"
                description="Create habits, tune the schedule, and keep your routine organized without losing progress history."
            >
                <template #actions>
                    <Link :href="route('habits.create')" class="btn-primary">New Habit</Link>
                </template>
            </PageHeader>

            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="eyebrow">Active</p>
                        <h2 class="text-2xl font-bold text-slate-900">In rotation</h2>
                    </div>
                    <div class="text-sm font-semibold text-slate-500">{{ activeHabits.length }} habits</div>
                </div>

                <div v-if="activeHabits.length" class="grid gap-4">
                    <HabitCard v-for="habit in activeHabits" :key="habit.id" :habit="habit" />
                </div>
                <EmptyState
                    v-else
                    title="Start with your first habit"
                    description="Build a realistic set of recurring routines you’ll actually enjoy checking off."
                >
                    <template #actions>
                        <Link :href="route('habits.create')" class="btn-primary">Create Habit</Link>
                    </template>
                </EmptyState>
            </section>

            <section class="space-y-4" v-if="archivedHabits.length">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="eyebrow">Archived</p>
                        <h2 class="text-2xl font-bold text-slate-900">Stored history</h2>
                    </div>
                    <div class="text-sm font-semibold text-slate-500">{{ archivedHabits.length }} archived</div>
                </div>

                <div class="grid gap-4">
                    <HabitCard v-for="habit in archivedHabits" :key="habit.id" :habit="habit" />
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
