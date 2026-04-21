<script setup>
import { useTheme } from '@/Composables/useTheme';
import { computed } from 'vue';

const { isDark, toggleTheme } = useTheme();

const label = computed(() => (isDark.value ? 'Light Mode' : 'Dark Mode'));
</script>

<template>
    <button type="button" class="btn-secondary gap-2 px-4 py-2" @click="toggleTheme">
        <svg
            v-if="isDark"
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            class="h-4 w-4"
        >
            <circle cx="12" cy="12" r="4" />
            <path d="M12 2v2.5M12 19.5V22M4.93 4.93l1.77 1.77M17.3 17.3l1.77 1.77M2 12h2.5M19.5 12H22M4.93 19.07l1.77-1.77M17.3 6.7l1.77-1.77" />
        </svg>
        <svg
            v-else
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            class="h-4 w-4"
        >
            <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" />
        </svg>
        <span>{{ label }}</span>
    </button>
</template>
