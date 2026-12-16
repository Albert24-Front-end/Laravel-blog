<script setup lang="ts">
import {Head, Link, useForm} from "@inertiajs/vue3";

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

function submitRegData(): void {
    // запускается Laravel, который находит Route POST /auth/register и создаёт RegisterRequest.php
    form.post('/auth/register', {
        onSuccess: () => form.reset(),
    });
}
</script>

<template>
    <Head title="Register" />
    <div class="hero min-h-[calc(100vh-16rem)]">
        <div class="hero-content flex-col">
            <div class="card w-96 bg-base-100">
                <div class="card-body">
                    <h1 class="text-xl mt-1 font-bold text-center mb-6">Create Account</h1>

                    <form @submit.prevent="submitRegData">
                        <label class="floating-label mb-6">
                            <span>Name</span>
                            <input v-model="form.name" type="text" name="name" placeholder="Name" autocomplete="name" class="input input-bordered w-full" :class="{ 'input-error': form.errors.name }" required/>
                        </label>

                        <div v-if="form.errors.name" class="mt-1 text-sm text-error">
                            {{ form.errors.name }}
                        </div>

                        <label class="floating-label mb-6">
                            <span>Email</span>
                            <input v-model="form.email" type="email" name="email" placeholder="Email" autocomplete="email" class="input input-bordered w-full" :class="{ 'input-error': form.errors.email }" required/>
                        </label>
                        <div v-if="form.errors.email" class="mt-1 text-sm text-error">
                            {{ form.errors.email }}
                        </div>

                        <label class="floating-label mb-6">
                            <span>Password</span>
                            <input v-model="form.password" type="password" name="password" placeholder="Password" autocomplete="new-password" class="input input-bordered w-full" :class="{ 'input-error': form.errors.password }" required/>
                        </label>
                        <div v-if="form.errors.password" class="mt-1 text-sm text-error">
                            {{ form.errors.password }}
                        </div>

                        <label class="floating-label mb-6">
                            <span>Password Confirmation</span>
                            <input v-model="form.password_confirmation" type="password" name="password_confirmation" placeholder="Password Confirmation" autocomplete="new-password" class="input input-bordered w-full" required/>
                        </label>

                        <div class="form-control mt-8">
                            <button type="submit" :disabled="form.processing" class="btn btn-primary btn-sm w-full">{{ form.processing ? 'Signing Up...' : 'Register' }}</button>
                        </div>
                    </form>

                    <div class="divider">OR</div>
                    <p class="text-center text-sm">
                        Already have an account?
                        <Link href="/auth/login" class="link link-primary">Sign in</Link>
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
