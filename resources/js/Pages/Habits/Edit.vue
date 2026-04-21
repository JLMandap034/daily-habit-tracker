<script setup>
import HabitForm from '@/Components/Habits/HabitForm.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    habit: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head title="Edit Habit" />

    <AuthenticatedLayout>
        <div class="space-y-8">
            <PageHeader
                title="Refine your habit"
                description="Adjust the goal, schedule, or framing until the routine fits your life."
            />

            <div class="panel p-6 sm:p-8">
                <HabitForm :habit="habit" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
