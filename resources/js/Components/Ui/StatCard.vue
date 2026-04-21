<script setup>
defineProps({
    label: {
        type: String,
        required: true,
    },
    value: {
        type: [String, Number],
        required: true,
    },
    hint: {
        type: String,
        default: '',
    },
});
</script>

<template>
    <div class="panel p-5">
        <p class="text-sm font-semibold text-slate-500">{{ label }}</p>
        <div class="mt-3 text-3xl font-extrabold text-slate-900">{{ value }}</div>
        <p v-if="hint" class="mt-2 text-sm text-slate-500">{{ hint }}</p>
    </div>
</template>
