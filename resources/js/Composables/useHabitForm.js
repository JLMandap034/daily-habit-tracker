import { useForm } from '@inertiajs/vue3';
import {
    colorOptions,
    frequencyOptions,
    habitIconOptions,
    weekdayOptions,
} from '@/Utils/habitOptions';

export function useHabitForm(habit = null) {
    const form = useForm({
        name: habit?.name ?? '',
        description: habit?.description ?? '',
        color: habit?.color ?? colorOptions[0],
        icon: habit?.icon ?? habitIconOptions[0].value,
        frequency_type: habit?.frequency_type ?? frequencyOptions[0].value,
        frequency_days: habit?.frequency_days ?? [],
        target_count: String(habit?.target_count ?? 1),
        active: habit?.active ?? true,
    });

    return {
        form,
        colorOptions,
        frequencyOptions,
        habitIconOptions,
        weekdayOptions,
    };
}
