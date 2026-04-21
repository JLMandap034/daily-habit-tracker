import {
    BeakerIcon,
    BoltIcon,
    BookOpenIcon,
    CodeBracketIcon,
    MoonIcon,
    SparklesIcon,
} from '@heroicons/vue/24/outline';

export const frequencyOptions = [
    { value: 'daily', label: 'Daily' },
    { value: 'specific_days', label: 'Specific Days' },
];

export const weekdayOptions = [
    { value: 1, label: 'Mon' },
    { value: 2, label: 'Tue' },
    { value: 3, label: 'Wed' },
    { value: 4, label: 'Thu' },
    { value: 5, label: 'Fri' },
    { value: 6, label: 'Sat' },
    { value: 7, label: 'Sun' },
];

export const colorOptions = ['#0F766E', '#2563EB', '#D97706', '#DC2626', '#7C3AED', '#059669'];

export const habitIconOptions = [
    { value: 'droplet', label: 'Water', component: BeakerIcon },
    { value: 'bolt', label: 'Workout', component: BoltIcon },
    { value: 'book-open', label: 'Reading', component: BookOpenIcon },
    { value: 'code-bracket', label: 'Coding', component: CodeBracketIcon },
    { value: 'moon', label: 'Sleep', component: MoonIcon },
    { value: 'sparkles', label: 'Meditation', component: SparklesIcon },
];

export function resolveHabitIcon(iconName) {
    return habitIconOptions.find((option) => option.value === iconName)?.component ?? SparklesIcon;
}

export function formatFrequency(habit) {
    if (habit.frequency_type === 'daily') {
        return 'Every day';
    }

    const labels = weekdayOptions
        .filter((option) => (habit.frequency_days ?? []).includes(option.value))
        .map((option) => option.label);

    return labels.join(', ') || 'Custom';
}
