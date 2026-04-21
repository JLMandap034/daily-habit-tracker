<script setup>
import { router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    habit: {
        type: Object,
        required: true,
    },
});

const target = computed(() => Number(props.habit.target_count) || 1);
const isCountBased = computed(() => props.habit.is_count_based);

function clampProgress(value) {
    const numericValue = Number(value ?? 0);

    if (!Number.isFinite(numericValue)) {
        return 0;
    }

    return Math.max(0, Math.min(Math.round(numericValue), target.value));
}

function resolveProgress(log = props.habit.today_log) {
    if (!log) {
        return 0;
    }

    const normalizedProgress = clampProgress(log.progress_count);

    if (normalizedProgress > 0) {
        return normalizedProgress;
    }

    return log.completed ? target.value : 0;
}

function normalizeNotes(value = props.habit.today_log?.notes) {
    return value ?? '';
}

const progress = ref(resolveProgress());
const notes = ref(normalizeNotes());
const completed = computed(() => progress.value >= target.value);
const progressPercent = computed(() => Math.min(100, Math.round((progress.value / target.value) * 100)));

watch(
    () => props.habit.id,
    () => {
        progress.value = resolveProgress();
        notes.value = normalizeNotes();
    },
);

function submit(nextProgress) {
    const safeProgress = clampProgress(nextProgress);
    progress.value = safeProgress;

    router.post(
        route('habits.check-ins.store', props.habit.id),
        {
            progress_count: safeProgress,
            completed: safeProgress >= target.value,
            notes: notes.value.trim() || null,
        },
        {
            preserveScroll: true,
            preserveState: true,
        },
    );
}

function saveNotes() {
    const safeProgress = completed.value ? target.value : clampProgress(progress.value);

    progress.value = safeProgress;

    router.post(
        route('habits.check-ins.store', props.habit.id),
        {
            progress_count: safeProgress,
            completed: safeProgress >= target.value,
            notes: notes.value.trim() || null,
        },
        {
            preserveScroll: true,
            preserveState: true,
        },
    );
}

function toggleBoolean() {
    submit(completed.value ? 0 : target.value);
}

function increment() {
    submit(progress.value + 1);
}

function decrement() {
    submit(progress.value - 1);
}
</script>

<template>
    <div class="space-y-4">
        <div class="h-2 overflow-hidden rounded-full bg-slate-100">
            <div
                class="h-full rounded-full bg-teal-600 transition-all"
                :style="{ width: `${progressPercent}%` }"
            ></div>
        </div>

        <div class="flex items-center justify-between gap-3">
            <div>
                <div class="text-sm font-semibold text-slate-900">
                    {{ progress }}/{{ target }}
                </div>
                <div class="text-xs text-slate-500">
                    {{ completed ? 'Completed for today' : 'Still in progress' }}
                </div>
            </div>

            <div v-if="isCountBased" class="flex items-center gap-2">
                <button type="button" class="btn-secondary px-3 py-2" @click="decrement">-</button>
                <button type="button" class="btn-primary px-3 py-2" @click="increment">+</button>
            </div>

            <button v-else type="button" class="btn-primary px-4 py-2" @click="toggleBoolean">
                {{ completed ? 'Undo' : 'Complete' }}
            </button>
        </div>

        <div class="space-y-2">
            <div class="flex items-center justify-between gap-3">
                <label class="text-sm font-semibold text-slate-700">Today's note</label>
                <button type="button" class="btn-secondary px-3 py-2 text-xs" @click="saveNotes">
                    Save note
                </button>
            </div>
            <textarea
                v-model="notes"
                rows="3"
                class="field-input"
                placeholder="Add context for today's check-in..."
            ></textarea>
            <p class="text-xs text-slate-500">
                Notes are saved together with your completion update, so you can explain what today looked like.
            </p>
        </div>
    </div>
</template>
