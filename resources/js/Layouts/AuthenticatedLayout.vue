<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import FlashBanner from '@/Components/Ui/FlashBanner.vue';
import ThemeToggle from '@/Components/Ui/ThemeToggle.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const page = usePage();
const mobileOpen = ref(false);

const navItems = [
    { label: 'Dashboard', route: 'dashboard' },
    { label: 'Habits', route: 'habits.index' },
    { label: 'Analytics', route: 'analytics.index' },
    { label: 'Profile', route: 'profile.edit' },
];

const user = computed(() => page.props.auth.user);
</script>

<template>
    <div class="min-h-screen px-4 py-4 sm:px-6 lg:px-8">
        <div class="mx-auto flex max-w-7xl gap-6">
            <aside class="app-shell hidden w-72 flex-col justify-between p-6 lg:flex">
                <div class="space-y-8">
                    <ApplicationLogo />

                    <nav class="space-y-2">
                        <Link
                            v-for="item in navItems"
                            :key="item.route"
                            :href="route(item.route)"
                            class="flex items-center justify-between rounded-2xl px-4 py-3 text-sm font-semibold transition"
                            :class="
                                route().current(item.route)
                                    ? 'bg-slate-900 text-white shadow-lg shadow-slate-900/15'
                                    : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900'
                            "
                        >
                            <span>{{ item.label }}</span>
                            <span v-if="route().current(item.route)" class="text-xs uppercase tracking-[0.18em] text-teal-200">
                                Active
                            </span>
                        </Link>
                    </nav>

                    <div class="soft-panel p-5">
                        <p class="eyebrow">Momentum</p>
                        <h3 class="mt-3 text-xl font-bold text-slate-900">Small actions, repeated.</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Check in, protect the streak, and let the dashboard surface the pattern.
                        </p>
                    </div>
                </div>

                <div class="soft-panel flex items-center justify-between p-4">
                    <div>
                        <div class="text-sm font-semibold text-slate-900">{{ user?.name }}</div>
                        <div class="text-xs text-slate-500">{{ user?.email }}</div>
                    </div>
                    <Link :href="route('logout')" method="post" as="button" class="btn-secondary px-4 py-2">
                        Log Out
                    </Link>
                </div>
            </aside>

            <div class="min-w-0 flex-1">
                <div class="app-shell min-h-[calc(100vh-2rem)] overflow-hidden">
                    <header class="border-b border-white/70 px-5 py-4 sm:px-8 sm:py-6">
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <button
                                    type="button"
                                    class="btn-secondary px-4 py-2 lg:hidden"
                                    @click="mobileOpen = !mobileOpen"
                                >
                                    Menu
                                </button>
                                <div>
                                    <div class="eyebrow">Today</div>
                                    <div class="text-lg font-bold text-slate-900">
                                        Welcome, {{ user?.name?.split(' ')[0] ?? 'there' }}
                                    </div>
                                </div>
                            </div>

                            <div class="hidden items-center gap-3 sm:flex">
                                <ThemeToggle />
                                <Link :href="route('profile.edit')" class="btn-secondary px-4 py-2">
                                    Settings
                                </Link>
                            </div>
                        </div>
                    </header>

                    <div class="px-5 py-5 sm:px-8 sm:py-6">
                        <FlashBanner />

                        <div v-if="$slots.header" class="mb-6">
                            <slot name="header" />
                        </div>

                        <main>
                            <slot />
                        </main>
                    </div>
                </div>
            </div>
        </div>

        <div
            v-if="mobileOpen"
            class="fixed inset-0 z-50 bg-slate-950/30 px-4 py-6 lg:hidden"
            @click.self="mobileOpen = false"
        >
            <div class="panel mx-auto max-w-sm p-5">
                <div class="mb-4 flex items-center justify-between">
                    <ApplicationLogo />
                    <div class="flex items-center gap-2">
                        <ThemeToggle />
                        <button type="button" class="btn-secondary px-4 py-2" @click="mobileOpen = false">
                            Close
                        </button>
                    </div>
                </div>
                <nav class="space-y-2">
                    <Link
                        v-for="item in navItems"
                        :key="item.route"
                        :href="route(item.route)"
                        class="block rounded-2xl px-4 py-3 text-sm font-semibold"
                        :class="
                            route().current(item.route)
                                ? 'bg-slate-900 text-white'
                                : 'bg-slate-50 text-slate-700'
                        "
                        @click="mobileOpen = false"
                    >
                        {{ item.label }}
                    </Link>
                </nav>
            </div>
        </div>
    </div>
</template>
