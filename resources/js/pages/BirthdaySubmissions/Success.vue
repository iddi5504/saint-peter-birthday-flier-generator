<template>
    <Head title="Submission Successful" />

    <div class="min-h-screen bg-white px-4 py-12 sm:px-6 lg:px-8 relative overflow-hidden">
        <!-- Decorative birthday elements -->
        <div class="absolute top-10 left-10 text-4xl opacity-20 animate-bounce" style="animation-delay: 0s">🎂</div>
        <div class="absolute top-20 right-20 text-3xl opacity-20 animate-bounce" style="animation-delay: 0.5s">🎉</div>
        <div class="absolute bottom-20 left-1/4 text-3xl opacity-20 animate-bounce" style="animation-delay: 1s">🎈</div>
        <div class="absolute bottom-10 right-1/3 text-4xl opacity-20 animate-bounce" style="animation-delay: 0.3s">🎊</div>
        <div class="absolute top-1/3 right-10 text-3xl opacity-20 animate-bounce" style="animation-delay: 0.7s">🎁</div>

        <div class="mx-auto max-w-md relative z-10">
            <!-- Success Card -->
            <div class="rounded-lg bg-white p-8 border border-primary shadow-lg">
                <!-- Success Icon -->
                <div class="flex justify-center mb-6">
                    <div class="flex h-20 w-20 items-center justify-center rounded-full bg-primary shadow-lg">
                        <svg class="h-10 w-10 text-primary-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>

                <!-- Success Message -->
                <h1 class="mb-2 text-3xl font-bold text-center text-primary">
                    🎉 Congratulations! 🎉
                </h1>
                <p class="mb-6 text-center text-gray-700 text-lg font-semibold">
                    Your birthday information has been saved!
                </p>

                <!-- Submission Details -->
                <div class="space-y-4 bg-gray-50 p-6 rounded-lg mb-6 border border-gray-200">
                    <div class="flex justify-between items-start pb-3 border-b border-gray-200">
                        <span class="text-sm font-medium text-gray-700">🎂 Name:</span>
                        <span class="text-sm text-gray-900 font-bold">{{ submission.name }}</span>
                    </div>
                    <div v-if="submission.title" class="flex justify-between items-start pb-3 border-b border-gray-200">
                        <span class="text-sm font-medium text-gray-700">👔 Title:</span>
                        <span class="text-sm text-gray-900 font-bold">{{ submission.title }}</span>
                    </div>
                    <div class="flex justify-between items-start pb-3 border-b border-gray-200">
                        <span class="text-sm font-medium text-gray-700">📅 Date of Birth:</span>
                        <span class="text-sm text-gray-900 font-bold">{{ formatDate(submission.date_of_birth) }}</span>
                    </div>
                    <div class="flex justify-between items-start pb-3 border-b border-gray-200">
                        <span class="text-sm font-medium text-gray-700">📜 Year of Completion:</span>
                        <span class="text-sm text-gray-900 font-bold">{{ submission.year_of_completion }}</span>
                    </div>
                    <div class="flex justify-between items-start pb-3 border-b border-gray-200">
                        <span class="text-sm font-medium text-gray-700">🏢 Place of Work:</span>
                        <span class="text-sm text-gray-900 font-bold">{{ submission.place_of_work }}</span>
                    </div>
                    <div v-if="submission.image_url" class="flex justify-center pt-4">
                        <div class="h-36 w-36 rounded-lg overflow-hidden border-4 border-primary shadow-lg">
                            <img :src="submission.image_url" :alt="submission.name" class="h-full w-full object-cover" />
                        </div>
                    </div>
                </div>

              

                <!-- Message -->
                <p class="text-center text-sm text-gray-700 mb-6 leading-relaxed">
                    ✨ Thank you for submitting your information! Your birthday will be celebrated in style! ✨
                </p>

                <!-- Action Button -->
                <Link
                    href="/"
                    class="block w-full rounded-lg bg-primary px-4 py-3 text-center font-bold text-primary-foreground hover:opacity-90 transition"
                >
                    🏠 Back to Home
                </Link>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

defineOptions({
    layout: ()=> null,
});

interface BirthdaySubmission {
    id: number;
    name: string;
    title?: string;
    date_of_birth: string;
    year_of_completion: number;
    place_of_work: string;
    image_path?: string;
    image_url?: string;
}

defineProps<{
    submission: BirthdaySubmission;
}>();

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('en-US', {
        month: 'long',
        day: 'numeric',
        year: 'numeric',
    });
};
</script>
