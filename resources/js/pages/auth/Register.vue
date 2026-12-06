
<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import { login } from '@/routes';
import { store } from '@/routes/register';
</script>

<template>
    <Head title="Register" />

    <div class="min-h-screen flex items-center justify-center bg-white px-6 py-12">
        <div class="w-full max-w-xs px-3">
            <h1 class="mb-12 pt-6 text-2xl font-semibold text-center">
                Register
            </h1>

            <Form
                v-bind="store.form()"
                :reset-on-success="['password', 'password_confirmation']"
                v-slot="{ errors, processing }"
                class="space-y-4"
            >
                <div class="pb-1">
                    <Input name="name" placeholder="Name" required autocomplete="name" />
                    <InputError :message="errors.name" />
                </div>

                <div class="pb-1">
                    <Input name="email" type="email" placeholder="Email" required autocomplete="email" />
                    <InputError :message="errors.email" />
                </div>

                <div class="pb-1">
                    <Input name="password" type="password" placeholder="Password" required autocomplete="new-password" />
                    <InputError :message="errors.password" />
                </div>

                <div class="pb-1">
                    <Input name="password_confirmation" type="password" placeholder="Confirm password" required autocomplete="new-password" />
                    <InputError :message="errors.password_confirmation" />
                </div>

                <button
                    type="submit"
                    :disabled="processing"
                    class="w-full rounded-md bg-black px-4 py-3 text-white transition hover:bg-gray-800 disabled:opacity-50"
                >
                    Register
                </button>

                <p class="pt-4 text-center text-sm">
                    <a :href="login().url" class="underline underline-offset-4">
                        Log in
                    </a>
                </p>
            </Form>
        </div>
    </div>
</template>
