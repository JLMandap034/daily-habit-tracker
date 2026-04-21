<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import ThemeToggle from '@/Components/Ui/ThemeToggle.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    features: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <Head title="Welcome" />

    <div class="min-h-screen px-4 py-5 sm:px-6 lg:px-8">
        <div class="mx-auto flex max-w-7xl flex-col gap-6">
            <header class="panel flex items-center justify-between px-6 py-5">
                <ApplicationLogo />

                <nav class="flex items-center gap-3">
                    <ThemeToggle />
                    <Link v-if="canLogin" :href="route('login')" class="btn-secondary">Log In</Link>
                    <Link v-if="canRegister" :href="route('register')" class="btn-primary">Create Account</Link>
                </nav>
            </header>

            <main class="grid gap-6 lg:grid-cols-[1.1fr,0.9fr]">
                <section class="panel overflow-hidden px-8 py-10 sm:px-10 sm:py-12">
                    <div class="space-y-8">
                        <div class="space-y-4">
                            <p class="eyebrow">Portfolio-ready daily habit tracking</p>
                            <h1 class="display-title max-w-4xl text-6xl leading-none sm:text-7xl">
                                A calmer way to stay consistent.
                            </h1>
                            <p class="max-w-2xl text-lg leading-8 text-slate-600">
                                Track daily and scheduled habits, update progress in seconds, and see your
                                streaks and completion trends without leaving the flow of the day.
                            </p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div class="soft-panel p-5">
                                <div class="text-3xl font-extrabold text-slate-900">Daily</div>
                                <p class="mt-2 text-sm text-slate-600">Supports yes/no and count-based check-ins.</p>
                            </div>
                            <div class="soft-panel p-5">
                                <div class="text-3xl font-extrabold text-slate-900">Streaks</div>
                                <p class="mt-2 text-sm text-slate-600">Skips non-scheduled days so the math stays fair.</p>
                            </div>
                            <div class="soft-panel p-5">
                                <div class="text-3xl font-extrabold text-slate-900">Mobile</div>
                                <p class="mt-2 text-sm text-slate-600">API-ready backend prepared for future mobile apps.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="panel px-6 py-8 sm:px-8">
                    <p class="eyebrow">What You Get</p>
                    <div class="mt-4 space-y-4">
                        <div
                            v-for="feature in features"
                            :key="feature"
                            class="soft-panel flex items-start gap-4 p-5"
                        >
                            <div class="mt-1 h-3 w-3 rounded-full bg-teal-600"></div>
                            <p class="text-sm leading-7 text-slate-600">{{ feature }}</p>
                        </div>
                    </div>

                    <div class="mt-8 rounded-[28px] bg-slate-900 px-6 py-8 text-white">
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-200">Start now</p>
                        <h2 class="mt-3 text-3xl font-bold">Make your next streak easier to keep.</h2>
                        <p class="mt-3 text-sm leading-7 text-slate-300">
                            Set up a few habits, log today’s progress, and let the dashboard show you where consistency is already compounding.
                        </p>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <Link v-if="canRegister" :href="route('register')" class="btn-primary bg-white text-slate-900 hover:bg-slate-100">
                                Create an Account
                            </Link>
                            <Link v-if="canLogin" :href="route('login')" class="btn-secondary border-white/20 bg-white/10 text-white hover:bg-white/20">
                                Sign In
                            </Link>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
</template>
