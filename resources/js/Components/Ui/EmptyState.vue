<script setup>
defineProps({
    title: {
        type: String,
        required: true,
    },
    description: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <div class="panel px-6 py-10 text-center">
        <p class="eyebrow">Nothing Here Yet</p>
        <h3 class="mt-3 text-2xl font-bold text-slate-900">{{ title }}</h3>
        <p class="mx-auto mt-3 max-w-md text-sm leading-6 text-slate-600">
            {{ description }}
        </p>
        <div v-if="$slots.actions" class="mt-6">
            <slot name="actions" />
        </div>
    </div>
</template>
