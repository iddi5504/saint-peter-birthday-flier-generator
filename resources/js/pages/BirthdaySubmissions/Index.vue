<template>
    <Head title="Birthday Submissions" />

    <div class="min-h-screen bg-white px-4 py-12 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-6xl">
            <div class="mb-8">
                <h1 class="mb-2 text-3xl font-bold text-gray-900">
                    Birthday Submissions
                </h1>
                <p class="text-gray-600">
                    Total submissions: {{ submissions.total }}
                </p>
            </div>

            <!-- No submissions message -->
            <div v-if="submissions.data.length === 0" class="rounded-lg bg-gray-50 p-8 text-center border border-gray-200">
                <p class="text-gray-600">
                    No submissions yet. Share the submission link with your students.
                </p>
            </div>

            <!-- Submissions Grid -->
            <div v-else class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <button
                    v-for="submission in submissions.data"
                    :key="submission.id"
                    @click="$inertia.visit(show(submission.id).url)"
                    class="overflow-hidden rounded-lg bg-white border border-gray-200 transition hover:shadow-md hover:cursor-pointer text-left"
                >
                    <!-- Image -->
                    <div v-if="submission.image_url" class="relative h-48 bg-gray-200">
                        <img
                            :src="submission.image_url"
                            :alt="submission.name"
                            class="h-full w-full object-contain"
                        />
                    </div>
                    <div v-else class="flex h-48 items-center justify-center bg-gray-100">
                        <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>

                    <!-- Content -->
                    <div class="p-4">
                        <h3 class="text-lg font-bold text-gray-900">
                            <span v-if="submission.title">{{ submission.title }} </span>{{ submission.name }}
                        </h3>
                        <p class="text-sm text-gray-600">
                            {{ formatDate(submission.date_of_birth) }}
                        </p>
                        <div class="mt-3 space-y-1 text-sm">
                            <p class="text-gray-700">
                                <span class="font-semibold">Year of Completion:</span> {{ submission.year_of_completion }}
                            </p>
                            <p class="text-gray-700">
                                <span class="font-semibold">Place of Work:</span> {{ submission.place_of_work }}
                            </p>
                        </div>

                        <!-- Actions -->
                        <div class="mt-4 flex gap-2">
                            <Link
                                :href="edit(submission.id).url"
                                class="flex-1 rounded bg-primary px-3 py-2 text-center text-sm font-medium text-primary-foreground hover:opacity-90"
                            >
                                Edit
                            </Link>
                            <button
                                @click="handleDelete(submission.id)"
                                :disabled="deleting === submission.id"
                                class="flex-1 rounded bg-red-600 px-3 py-2 text-center text-sm font-medium text-white hover:opacity-90 disabled:opacity-50"
                            >
                                <Spinner v-if="deleting === submission.id" class="mr-1 inline-block" />
                                Delete
                            </button>
                        </div>
                    </div>
                </button>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { destroy, edit, show } from '@/routes/birthday-submissions';
import { ref } from 'vue';

export interface BirthdaySubmission {
    id: number;
    name: string;
    title?: string;
    date_of_birth: string;
    year_of_completion: number;
    place_of_work: string;
    image_path?: string;
    image_url?: string;
    created_at: string;
}

defineProps<{
    submissions: {
        data: BirthdaySubmission[];
        current_page: number;
        last_page: number;
        total: number;
    };
}>();

const deleting = ref<number | null>(null);

const handleDelete = (id: number) => {
    if (confirm('Are you sure you want to delete this submission?')) {
        deleting.value = id;
        router.delete(destroy(id).url, {
            onFinish: () => {
                deleting.value = null;
            },
        });
    }
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('en-US', {
        month: 'long',
        day: 'numeric',
        year: 'numeric',
    });
};
</script>
