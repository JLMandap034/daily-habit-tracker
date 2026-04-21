<script setup>
import HabitForm from '@/Components/Habits/HabitForm.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Create Habit" />

    <AuthenticatedLayout>
        <div class="space-y-8">
            <PageHeader
                title="Create a new habit"
                description="Choose the schedule, pick a target, and make the routine feel easy to keep."
            />

            <div class="panel p-6 sm:p-8">
                <HabitForm />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
