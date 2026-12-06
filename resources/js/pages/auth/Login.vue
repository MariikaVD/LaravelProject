<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import { store } from '@/routes/login';
</script>

<template>
    <Head title="Login" />

    <div class="min-h-screen flex items-center justify-center bg-white p-4">
        <div class="w-full max-w-xs">
            <h1 class="mb-5 text-center text-xl">Login</h1>

            <Form
                v-bind="store.form()"
                v-slot="{ errors, processing }"
                class="space-y-3"
            >
                <div>
                    <Input name="email" type="email" placeholder="Email" required />
                    <InputError :message="errors.email" />
                </div>

                <div>
                    <Input name="password" type="password" placeholder="Password" required />
                    <InputError :message="errors.password" />
                </div>

                <button
                    type="submit"
                    :disabled="processing"
                    class="w-full bg-black py-2 text-white disabled:opacity-50"
                >
                    Login
                </button>

                <p class="text-center text-sm">
                    <a href="/register" class="underline">Register</a>
                </p>
            </Form>
        </div>
    </div>
</template>