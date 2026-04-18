<template>
    <Head title="Submit Birthday Information" />

    <div class="min-h-screen bg-white px-4 py-12 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-md rounded-lg bg-white p-8 border border-gray-200">
            <h1 class="mb-2 text-2xl font-bold text-gray-900">
                Birthday Information
            </h1>
            <p class="mb-6 text-sm text-gray-600">
                Please fill in your details to be included in the birthday flier
            </p>

            <!-- Flash Messages -->
            <div v-if="($page.props.flash as any)?.success" class="mb-4 rounded-lg bg-green-50 p-4 text-sm text-green-800 border border-green-200">
                {{ ($page.props.flash as any).success }}
            </div>
            <div v-if="($page.props.flash as any)?.error" class="mb-4 rounded-lg bg-red-50 p-4 text-sm text-red-800 border border-red-200">
                {{ ($page.props.flash as any).error }}
            </div>

            <form @submit.prevent="$inertia.post(store().url, formData)" class="space-y-4">
                <!-- Name -->
                <div>
                    <Label for="name" class="mb-2 block text-sm font-medium text-gray-900">
                        Name *
                    </Label>
                    <Input
                        id="name"
                        v-model="formData.name"
                        type="text"
                        required
                        placeholder="Enter your full name"
                        class="w-full bg-white text-gray-900 placeholder-gray-400"
                        :class="{ 'border-red-500': $page.props.errors?.name }"
                    />
                    <InputError :message="$page.props.errors?.name as string" />
                </div>

                <!-- Title -->
                <div>
                    <Label for="title" class="mb-2 block text-sm font-medium text-gray-900">
                        Title (Optional)
                    </Label>
                    <Input
                        id="title"
                        v-model="formData.title"
                        type="text"
                        placeholder="e.g., Dr., Prof., Mr., Ms."
                        class="w-full bg-white text-gray-900 placeholder-gray-400"
                    />
                </div>

                <!-- Date of Birth -->
                <div>
                    <Label for="dob" class="mb-2 block text-sm font-medium text-gray-900">
                        Date of Birth *
                    </Label>
                    <Input
                        id="date_of_birth"
                        v-model="formData.date_of_birth"
                        type="date"
                        required
                        class="w-full bg-white text-gray-900"
                        :class="{ 'border-red-500': $page.props.errors?.date_of_birth }"
                    />
                    <InputError :message="$page.props.errors?.date_of_birth as string" />
                </div>

                <!-- Year of Completion -->
                <div>
                    <Label for="year_of_completion" class="mb-2 block text-sm font-medium text-gray-900">
                        Year of Completion *
                    </Label>
                    <Input
                        id="year_of_completion"
                        v-model.number="formData.year_of_completion"
                        type="number"
                        required
                        :min="1900"
                        :max="new Date().getFullYear()"
                        class="w-full bg-white text-gray-900"
                        :class="{ 'border-red-500': $page.props.errors?.year_of_completion }"
                    />
                    <InputError :message="$page.props.errors?.year_of_completion as string" />
                </div>

                <!-- Place of Work -->
                <div>
                    <Label for="place_of_work" class="mb-2 block text-sm font-medium text-gray-900">
                        Place of Work *
                    </Label>
                    <Input
                        id="place_of_work"
                        v-model="formData.place_of_work"
                        type="text"
                        required
                        placeholder="Where do you work?"
                        class="w-full bg-white text-gray-900 placeholder-gray-400"
                        :class="{ 'border-red-500': $page.props.errors?.place_of_work }"
                    />
                    <InputError :message="$page.props.errors?.place_of_work as string" />
                </div>

                <!-- Image Upload -->
                <div>
                    <Label for="image" class="mb-2 block text-sm font-medium text-gray-900">
                        Photo *
                    </Label>
                    <div class="rounded border-2 border-dashed border-gray-300 p-4" :class="{ 'border-red-500': $page.props.errors?.image }">
                        <input
                            id="image"
                            type="file"
                            accept="image/*"
                            required
                            @change="handleImageChange"
                            class="hidden"
                        />
                        <label for="image" class="flex flex-col items-center justify-center gap-2 cursor-pointer">
                            <div v-if="imagePreview" class="w-full">
                                <img :src="imagePreview" alt="Preview" class="mx-auto max-h-48 rounded" />
                            </div>
                            <div v-else class="text-center">
                                <svg class="mx-auto h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="text-sm font-medium text-gray-700">
                                    Click to upload a photo
                                </p>
                            </div>
                        </label>
                    </div>
                    <InputError :message="$page.props.errors?.image as string" />
                </div>

                <!-- Submit Button -->
                <Button  type="submit" class="w-full mt-6 bg-primary hover:opacity-90">
                    Submit Information
                </Button>
            </form>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { store } from '@/routes/birthday-submissions';
import { ref } from 'vue';


defineOptions({
    layout: ()=> null,
    title: 'Submit Your Birthday Information',
    description: 'Fill in your details and upload a photo for the birthday flier',
});

const formData = ref({
    name: '',
    title: '',
    date_of_birth: '',
    year_of_completion: new Date().getFullYear(),
    place_of_work: '',
    image: null as File | null,
    user_id: '1', // This will be set based on which teacher/admin submitted the link
});

const imagePreview = ref<string | null>(null);

const handleImageChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];
    if (file) {
        formData.value.image = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    }
};
</script>
