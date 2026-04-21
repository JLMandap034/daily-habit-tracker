<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useHabitForm } from '@/Composables/useHabitForm';

const props = defineProps({
    habit: {
        type: Object,
        default: null,
    },
});

const { form, colorOptions, frequencyOptions, habitIconOptions, weekdayOptions } = useHabitForm(props.habit);

function submit() {
    if (props.habit) {
        form.put(route('habits.update', props.habit.id));
        return;
    }

    form.post(route('habits.store'));
}

function toggleDay(day) {
    if (form.frequency_days.includes(day)) {
        form.frequency_days = form.frequency_days.filter((value) => value !== day);
        return;
    }

    form.frequency_days = [...form.frequency_days, day].sort();
}
</script>

<template>
    <form class="space-y-6" @submit.prevent="submit">
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="space-y-2">
                <InputLabel value="Habit Name" />
                <TextInput v-model="form.name" type="text" placeholder="Read 10 pages" />
                <InputError :message="form.errors.name" />
            </div>

            <div class="space-y-2">
                <InputLabel value="Daily Target" />
                <TextInput v-model="form.target_count" type="number" min="1" placeholder="1" />
                <InputError :message="form.errors.target_count" />
            </div>
        </div>

        <div class="space-y-2">
            <InputLabel value="Description" />
            <textarea
                v-model="form.description"
                rows="4"
                class="field-input"
                placeholder="What does success look like for this habit?"
            ></textarea>
            <InputError :message="form.errors.description" />
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="space-y-3">
                <InputLabel value="Frequency" />
                <div class="grid grid-cols-2 gap-3">
                    <button
                        v-for="option in frequencyOptions"
                        :key="option.value"
                        type="button"
                        class="rounded-2xl border px-4 py-3 text-sm font-semibold transition"
                        :class="
                            form.frequency_type === option.value
                                ? 'border-slate-900 bg-slate-900 text-white'
                                : 'border-slate-200 bg-white text-slate-600'
                        "
                        @click="form.frequency_type = option.value"
                    >
                        {{ option.label }}
                    </button>
                </div>

                <div v-if="form.frequency_type === 'specific_days'" class="space-y-2">
                    <div class="text-sm font-semibold text-slate-600">Choose active days</div>
                    <div class="flex flex-wrap gap-2">
                        <button
                            v-for="day in weekdayOptions"
                            :key="day.value"
                            type="button"
                            class="rounded-full px-4 py-2 text-sm font-semibold transition"
                            :class="
                                form.frequency_days.includes(day.value)
                                    ? 'bg-teal-600 text-white'
                                    : 'bg-slate-100 text-slate-600'
                            "
                            @click="toggleDay(day.value)"
                        >
                            {{ day.label }}
                        </button>
                    </div>
                </div>

                <InputError :message="form.errors.frequency_type || form.errors.frequency_days" />
            </div>

            <div class="space-y-3">
                <InputLabel value="Icon" />
                <div class="grid grid-cols-3 gap-3">
                    <button
                        v-for="option in habitIconOptions"
                        :key="option.value"
                        type="button"
                        class="rounded-2xl border px-4 py-4 transition"
                        :class="
                            form.icon === option.value
                                ? 'border-slate-900 bg-slate-900 text-white'
                                : 'border-slate-200 bg-white text-slate-600'
                        "
                        @click="form.icon = option.value"
                    >
                        <component :is="option.component" class="mx-auto h-6 w-6" />
                        <div class="mt-2 text-xs font-semibold">{{ option.label }}</div>
                    </button>
                </div>
                <InputError :message="form.errors.icon" />
            </div>
        </div>

        <div class="space-y-3">
            <InputLabel value="Color" />
            <div class="flex flex-wrap gap-3">
                <button
                    v-for="color in colorOptions"
                    :key="color"
                    type="button"
                    class="h-11 w-11 rounded-2xl border-4 transition"
                    :style="{ backgroundColor: color }"
                    :class="form.color === color ? 'border-slate-900 scale-105' : 'border-white'"
                    @click="form.color = color"
                ></button>
            </div>
            <InputError :message="form.errors.color" />
        </div>

        <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3">
            <input v-model="form.active" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500" />
            <span class="text-sm font-semibold text-slate-700">Habit is active and should appear in today’s checklist.</span>
        </label>

        <div class="flex flex-wrap items-center gap-3">
            <PrimaryButton :disabled="form.processing">
                {{ habit ? 'Save Changes' : 'Create Habit' }}
            </PrimaryButton>
            <SecondaryButton type="button" @click="$inertia.visit(route('habits.index'))">
                Cancel
            </SecondaryButton>
        </div>
    </form>
</template>
