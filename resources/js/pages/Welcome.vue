<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard, login } from '@/routes';
</script>

<template>
    <Head title="Saint Peters Birthday Tracker">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>

    <div class="flex min-h-screen flex-col items-center justify-center bg-white px-4">
        <div class="max-w-md w-full space-y-8">
            <!-- Logo and Header -->
            <div class="text-center space-y-4">
                <div class="flex h-16 w-16 items-center justify-center rounded-lg mx-auto overflow-hidden">
                    <img src="/saint-peters-logo.jpeg" alt="Saint Peters School" class="h-full w-full object-cover" />
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">
                        Saint Peters
                    </h1>
                    <h2 class="text-xl font-semibold text-gray-700 mb-2">
                        Birthday Tracker
                    </h2>
                    <p class="text-gray-600">
                        Celebrate with personalized birthday fliers
                    </p>
                </div>
            </div>

            <!-- Navigation -->
            <div class="space-y-3">
                <div v-if="$page.props.auth.user">
                    <!-- Admin Section -->
                    <div class="rounded-lg bg-gray-50 p-6 border border-gray-200">
                        <h2 class="font-semibold text-gray-900 mb-4">
                            Admin Dashboard
                        </h2>
                        <Link
                            :href="dashboard()"
                            class="block w-full rounded bg-primary px-4 py-2 text-center font-medium text-primary-foreground hover:opacity-90 transition"
                        >
                            View Submissions
                        </Link>
                    </div>
                    <form @submit.prevent="$inertia.post('/logout')" class="block">
                        <button type="submit" class="w-full rounded bg-gray-200 px-4 py-2 text-center font-medium text-gray-800 hover:bg-gray-300 transition">
                            Log Out
                        </button>
                    </form>
                </div>
                <div v-else>
                    <!-- Student Submission Section -->
                    <div class="rounded-lg bg-gray-50 p-6 border border-gray-200">
                        <h2 class="font-semibold text-gray-900 mb-4">
                            Student? Submit Your Info
                        </h2>
                        <Link
                            href="/submit"
                            class="block w-full rounded bg-primary px-4 py-2 text-center font-medium text-primary-foreground hover:opacity-90 transition mb-3"
                        >
                            Submit Birthday Info
                        </Link>
                    </div>

                    <!-- Teacher/Admin Login Section -->
                    <div class="rounded-lg bg-gray-50 p-6 border border-gray-200">
                        <h2 class="font-semibold text-gray-900 mb-4">
                            Teacher? Log In
                        </h2>
                        <Link
                            :href="login()"
                            class="block w-full rounded bg-primary px-4 py-2 text-center font-medium text-primary-foreground hover:opacity-90 transition"
                        >
                            Admin Login
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <p class="text-center text-sm text-gray-600">
                All submissions are securely stored and used only for birthday celebrations.
            </p>
        </div>
    </div>
</template>
