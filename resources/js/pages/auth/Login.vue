<template>
    <Head title="Log in" />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="w-full space-y-4"
    >
        <!-- Status Message -->
        <div
            v-if="status"
            class="rounded-lg bg-green-50 p-3 text-sm font-medium text-green-700"
        >
            {{ status }}
        </div>

        <!-- Email -->
        <div>
            <Label for="email" class="mb-2 block text-sm font-medium text-gray-900">
                Email Address
            </Label>
            <Input
                id="email"
                type="email"
                name="email"
                required
                autofocus
                autocomplete="email"
                placeholder="admin@school.com"
                class="w-full bg-white text-gray-900 placeholder-gray-400"
            />
            <InputError :message="errors.email" />
        </div>

        <!-- Password -->
        <div>
            <Label for="password" class="mb-2 block text-sm font-medium text-gray-900">
                Password
            </Label>
            <PasswordInput
                id="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Enter your password"
                class="w-full bg-white text-gray-900 placeholder-gray-400"
            />
            <InputError :message="errors.password" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <Label for="remember" class="flex items-center gap-2">
                <Checkbox id="remember" name="remember" />
                <span class="text-sm text-gray-700">Remember me</span>
            </Label>
        </div>

        <!-- Submit Button -->
        <Button
            type="submit"
            class="w-full bg-primary"
            :disabled="processing"
        >
            <Spinner v-if="processing" />
            Log In
        </Button>
    </Form>
</template>

<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { store } from '@/routes/login';

defineOptions({
    layout: {
        title: 'Log in to your account',
        description: 'Enter your email and password below to log in',
    },
});

defineProps<{
    status?: string;
}>();
</script>
