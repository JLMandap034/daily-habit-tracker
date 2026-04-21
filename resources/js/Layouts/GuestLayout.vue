<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import ThemeToggle from '@/Components/Ui/ThemeToggle.vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
</script>

<template>
    <div class="min-h-screen px-4 py-6 sm:px-6 lg:px-10">
        <div class="mx-auto grid min-h-[calc(100vh-3rem)] max-w-6xl gap-6 lg:grid-cols-[1.1fr,0.9fr]">
            <section class="panel relative overflow-hidden px-8 py-10 sm:px-10 sm:py-12">
                <div class="relative z-10 mb-6 flex justify-end">
                    <ThemeToggle />
                </div>
                <div class="absolute inset-0 bg-gradient-to-br from-teal-100/70 via-white/40 to-amber-100/70"></div>
                <div class="relative flex h-full flex-col justify-between">
                    <div class="space-y-10">
                        <Link :href="route('welcome')">
                            <ApplicationLogo />
                        </Link>

                        <div class="max-w-xl space-y-6">
                            <p class="eyebrow">Consistent by Design</p>
                            <h1 class="display-title text-5xl leading-none sm:text-6xl">
                                Build routines that survive busy weeks.
                            </h1>
                            <p class="max-w-lg text-base leading-7 text-slate-600 sm:text-lg">
                                Track habits, protect streaks, and see real momentum with a calm
                                dashboard that feels lightweight enough to use every day.
                            </p>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="soft-panel p-5">
                            <div class="text-2xl font-extrabold text-slate-900">Today</div>
                            <p class="mt-2 text-sm text-slate-600">
                                Quick check-ins keep your daily flow frictionless.
                            </p>
                        </div>
                        <div class="soft-panel p-5">
                            <div class="text-2xl font-extrabold text-slate-900">Streaks</div>
                            <p class="mt-2 text-sm text-slate-600">
                                Schedule-aware streak tracking rewards real consistency.
                            </p>
                        </div>
                        <div class="soft-panel p-5">
                            <div class="text-2xl font-extrabold text-slate-900">Insights</div>
                            <p class="mt-2 text-sm text-slate-600">
                                Weekly and monthly trends make progress visible.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="panel flex items-center justify-center px-6 py-8 sm:px-8">
                <div class="w-full max-w-md space-y-6">
                    <div class="space-y-2">
                        <p class="eyebrow">{{ page.props.app.name }}</p>
                        <h2 class="text-3xl font-extrabold text-slate-900">Welcome back</h2>
                    </div>
                    <slot />
                </div>
            </section>
        </div>
    </div>
</template>
