<template>
    <Head title="Birthday Flier Preview" />

    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 px-4 py-12 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-4xl">
            <!-- Header -->
            <div class="mb-8">
                <Link href="/submissions" class="text-primary hover:opacity-90 mb-4 inline-block font-medium">
                    ← Back to Submissions
                </Link>
                <h1 class="text-3xl font-bold text-gray-900">
                    Birthday Flier Preview
                </h1>
                <p class="text-gray-600 mt-2">Preview how the birthday flier will look</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Flier Preview -->
                <div class="lg:col-span-2">
                    <div class="bg-gradient-to-b from-primary/10 to-white rounded-2xl border-4 border-primary overflow-hidden shadow-2xl">
                        <!-- Header with Logo -->
                        <div class="bg-primary py-6 px-8 text-center">
                            <div class="flex justify-center mb-3">
                                <div class="h-12 w-12 rounded-full overflow-hidden bg-white border-2 border-white">
                                    <img src="/saint-peters-logo.jpeg" alt="Saint Peters" class="h-full w-full object-cover" />
                                </div>
                            </div>
                            <p class="text-white text-sm font-bold tracking-wider">SAINT PETERS</p>
                        </div>

                        <!-- Main Content -->
                        <div class="p-8 space-y-6">
                            <!-- Birthday Greeting -->
                            <div class="text-center space-y-2">
                                <p class="text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-primary to-green-600">
                                    🎉 HAPPY BIRTHDAY! 🎉
                                </p>
                                <div class="flex justify-center gap-2 py-2">
                                    <span class="text-2xl">🎂</span>
                                    <span class="text-2xl">🎈</span>
                                    <span class="text-2xl">🎁</span>
                                </div>
                            </div>

                            <!-- Person's Image -->
                            <div class="flex justify-center">
                                <div v-if="props.submission.image_url" class="relative">
                                    <div class="absolute inset-0 bg-gradient-to-r from-primary to-green-500 rounded-xl blur-lg opacity-30"></div>
                                    <img 
                                        :src="props.submission.image_url" 
                                        :alt="props.submission.name" 
                                        class="relative h-56 w-56 rounded-xl object-cover border-4 border-white shadow-lg"
                                    />
                                </div>
                                <div v-else class="flex h-56 w-56 items-center justify-center bg-gray-200 rounded-xl border-4 border-white">
                                    <svg class="h-20 w-20 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            </div>

                            <!-- Person's Name and Title -->
                            <div class="text-center space-y-2 py-4 border-t-2 border-b-2 border-primary/20">
                                <p class="text-3xl font-bold text-gray-900">
                                    <span v-if="props.submission.title" class="text-primary">{{ props.submission.title }}</span>
                                    <span v-if="props.submission.title">&nbsp;</span>{{ props.submission.name }}
                                </p>
                            </div>

                            <!-- Details -->
                            <div class="grid grid-cols-2 gap-4 text-center">
                                <div class="bg-primary/5 rounded-lg p-4">
                                    <p class="text-sm font-medium text-gray-600">Year of Completion</p>
                                    <p class="text-2xl font-bold text-primary mt-1">{{ props.submission.year_of_completion }}</p>
                                </div>
                                <div class="bg-green-50 rounded-lg p-4">
                                    <p class="text-sm font-medium text-gray-600">Est.</p>
                                    <p class="text-2xl font-bold text-green-600 mt-1">{{ extractYear(props.submission.date_of_birth) }}</p>
                                </div>
                            </div>

                            <!-- Place of Work -->
                            <div v-if="props.submission.place_of_work" class="bg-gradient-to-r from-primary/10 to-green-50 rounded-lg p-4 text-center">
                                <p class="text-sm font-medium text-gray-600">Place of Work</p>
                                <p class="text-lg font-bold text-gray-900 mt-1">{{ props.submission.place_of_work }}</p>
                            </div>

                            <!-- Best Wishes -->
                            <div class="text-center pt-4">
                                <p class="text-lg font-bold text-primary italic">
                                    ✨ Best Wishes & Blessings ✨
                                </p>
                                <p class="text-sm text-gray-600 mt-2">May your day be filled with joy and celebration!</p>
                            </div>

                            <!-- Footer -->
                            <div class="text-center pt-4 border-t-2 border-primary/20">
                                <p class="text-xs text-gray-500">Saint Peters School Family</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submission Info -->
                <div class="space-y-4">
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <h3 class="font-bold text-gray-900 mb-4">Submission Details</h3>
                        <div class="space-y-3 text-sm">
                            <div>
                                <p class="text-gray-600 font-medium">Name</p>
                                <p class="text-gray-900 font-semibold">{{ props.submission.name }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 font-medium">Date of Birth</p>
                                <p class="text-gray-900 font-semibold">{{ formatDate(props.submission.date_of_birth) }}</p>
                            </div>
                            <div v-if="props.submission.title">
                                <p class="text-gray-600 font-medium">Title</p>
                                <p class="text-gray-900 font-semibold">{{ props.submission.title }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 font-medium">Year of Completion</p>
                                <p class="text-gray-900 font-semibold">{{ props.submission.year_of_completion }}</p>
                            </div>
                            <div v-if="props.submission.place_of_work">
                                <p class="text-gray-600 font-medium">Place of Work</p>
                                <p class="text-gray-900 font-semibold">{{ props.submission.place_of_work }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="space-y-2">
                        <Link
                            :href="edit(props.submission.id).url"
                            class="block w-full rounded-lg bg-primary px-4 py-3 text-center font-bold text-primary-foreground hover:opacity-90 transition"
                        >
                            ✏️ Edit
                        </Link>
                        <button
                            @click="handleDelete"
                            :disabled="deleting"
                            class="w-full rounded-lg bg-red-600 px-4 py-3 text-center font-bold text-white hover:opacity-90 transition disabled:opacity-50"
                        >
                            <Spinner v-if="deleting" class="mr-2 inline-block" />
                            🗑️ Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Spinner } from '@/components/ui/spinner';
import { destroy, edit } from '@/routes/birthday-submissions';
import { ref } from 'vue';
import AppSidebarLayout from '@/layouts/app/AppSidebarLayout.vue';

defineOptions({
    layout: AppSidebarLayout,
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

const props = defineProps<{
    submission: BirthdaySubmission;
}>();

const deleting = ref(false);

const handleDelete = () => {
    if (confirm('Are you sure you want to delete this submission?')) {
        deleting.value = true;
        router.delete(destroy(props.submission.id).url, {
            onFinish: () => {
                deleting.value = false;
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

const extractYear = (date: string) => {
    return new Date(date).getFullYear();
};
</script>
