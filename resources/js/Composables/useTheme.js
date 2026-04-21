import { computed, ref } from 'vue';

const STORAGE_KEY = 'daily-habit-tracker-theme';
const theme = ref('light');
let initialized = false;

function resolvePreferredTheme() {
    if (typeof window === 'undefined') {
        return 'light';
    }

    const storedTheme = window.localStorage.getItem(STORAGE_KEY);

    if (storedTheme === 'light' || storedTheme === 'dark') {
        return storedTheme;
    }

    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
}

function applyTheme(nextTheme) {
    theme.value = nextTheme;

    if (typeof document === 'undefined') {
        return;
    }

    document.documentElement.dataset.theme = nextTheme;
    document.documentElement.style.colorScheme = nextTheme;
    window.localStorage.setItem(STORAGE_KEY, nextTheme);
}

export function initializeTheme() {
    if (initialized) {
        return;
    }

    initialized = true;
    applyTheme(resolvePreferredTheme());
}

export function useTheme() {
    initializeTheme();

    const isDark = computed(() => theme.value === 'dark');

    function toggleTheme() {
        applyTheme(isDark.value ? 'light' : 'dark');
    }

    return {
        theme,
        isDark,
        toggleTheme,
    };
}
