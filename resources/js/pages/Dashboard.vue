<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { index } from '@/routes/birthday-submissions';

defineOptions({
    layout: {
        title: 'Admin Dashboard',
    },
});
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex min-h-screen flex-col items-center justify-center bg-white px-4">
        <div class="max-w-md w-full text-center space-y-6">
            <h1 class="text-3xl font-bold text-gray-900">
                Admin Dashboard
            </h1>
            <p class="text-gray-600">
                Manage birthday submissions
            </p>
            <Link
                :href="index().url"
                class="block w-full rounded bg-primary px-6 py-3 text-center font-medium text-primary-foreground hover:opacity-90 transition text-lg"
            >
                View All Submissions
            </Link>
        </div>
    </div>
</template>
