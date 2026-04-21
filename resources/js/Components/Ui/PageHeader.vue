<script setup>
defineProps({
    title: {
        type: String,
        required: true,
    },
    description: {
        type: String,
        default: '',
    },
});
</script>

<template>
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div class="max-w-2xl space-y-2">
            <p class="eyebrow">Daily Habit Tracker</p>
            <h1 class="display-title text-4xl sm:text-5xl">{{ title }}</h1>
            <p v-if="description" class="text-sm leading-7 text-slate-600 sm:text-base">
                {{ description }}
            </p>
        </div>

        <div v-if="$slots.actions" class="flex items-center gap-3">
            <slot name="actions" />
        </div>
    </div>
</template>
